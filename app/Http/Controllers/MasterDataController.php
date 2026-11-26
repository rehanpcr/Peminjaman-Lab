<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\MasterDataRequest;
use App\Models\BlockedSchedule;
use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\FacilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;

class MasterDataController extends Controller
{
    public function index(Request $request)
    {
        $resource = $request->route()->defaults['resource'];
        $records = match ($resource) {
            'buildings' => Building::withCount('rooms'),
            'rooms' => Room::with('building'),
            'blocks' => BlockedSchedule::with('room'),
            'accounts' => User::where('role', UserRole::User),
        };

        return view('admin.master', [
            'resource' => $resource, 'records' => $records->latest('id')->paginate(15),
            'record' => null, 'rooms' => [], 'buildings' => [],
        ]);
    }

    public function form(Request $request)
    {
        $resource = $request->route()->defaults['resource'];
        $record = $request->route('record') ?? $request->route('account');
        if ($record instanceof User) {
            Gate::authorize('manage-account', $record);
        }
        if ($record instanceof Building) {
            $record->load(['rooms' => fn ($rooms) => $rooms->orderBy('name')]);
        }

        return view('admin.master', [
            'resource' => $resource, 'records' => null, 'record' => $record,
            'rooms' => $resource === 'blocks' ? Room::orderBy('name')->get() : [],
            'buildings' => $resource === 'rooms' ? Building::orderBy('name')->get() : [],
        ]);
    }

    public function save(MasterDataRequest $request, FacilityService $facilities, AuditLogService $audit)
    {
        $resource = $request->route()->defaults['resource'];
        $record = $request->route('record') ?? $request->route('account');
        $actor = $request->user();
        $data = $request->validated();
        match ($resource) {
            'buildings' => $facilities->building($actor, $record ?? new Building, $data),
            'rooms' => $facilities->room($actor, $record ?? new Room, $data),
            'blocks' => $facilities->block($actor, $record ?? new BlockedSchedule, $data),
            'accounts' => DB::transaction(function () use ($record, $actor, $data, $audit) {
                $target = $record ? User::lockForUpdate()->findOrFail($record->id) : new User;
                Gate::authorize('manage-account', $target);
                $previousEmail = $target->email;
                $target->fill($data);
                $target->active = $data['active'];
                $target->save();
                if ($previousEmail && $previousEmail !== $target->email) {
                    DB::table('password_reset_tokens')->where('email', $previousEmail)->delete();
                }
                if (! $target->active) {
                    DB::table('sessions')->where('user_id', $target->id)->delete();
                    DB::table('password_reset_tokens')->where('email', $target->email)->delete();
                }
                $audit->record('account.saved', $actor, $target);
            }, 5),
        };

        return to_route('admin.'.$resource.'.index')->with('message', 'Data berhasil disimpan.');
    }

    public function removeBlock(Request $request, BlockedSchedule $block, FacilityService $service)
    {
        $service->removeBlock($request->user(), $block);

        return to_route('admin.blocks.index')->with('message', 'Jadwal blokir dihapus.');
    }

    public function reset(Request $request, User $account, AuditLogService $audit)
    {
        Gate::authorize('manage-account', $account);
        abort_unless($account->active, 403);
        Password::sendResetLink(['email' => $account->email, 'active' => true]);
        $audit->record('password.reset_requested', $request->user(), $account);

        return back()->with('message', 'Permintaan tautan reset diproses.');
    }
}
