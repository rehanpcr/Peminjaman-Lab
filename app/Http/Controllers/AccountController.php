<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class AccountController extends Controller
{
    public function profile(Request $request)
    {
        Gate::authorize('manageProfile', $request->user());

        return view('account.profile');
    }

    public function update(ProfileRequest $request, AuditLogService $audit)
    {
        $user = $request->user();
        $newPassword = $request->filled('password');
        DB::transaction(function () use ($user, $request, $audit) {
            $data = $request->safe();
            $user->update($data->only(['name', 'password']));
            if ($data->has('password') && filled($data['password'])) {
                DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
                $audit->record('password.changed', $user, $user);
            }
            $audit->record('profile.updated', $user, $user);
        });
        if ($newPassword) {
            $request->session()->regenerate(true);
        }

        return back()->with('message', 'Profil disimpan.');
    }

    public function security(Request $request)
    {
        return view('account.security', ['user' => $request->user()]);
    }

    public function enrollment(Request $request)
    {
        $user = $request->user();

        return view('account.enrollment', ['user' => $user]);
    }

    public function notifications(Request $request)
    {
        return view('account.notifications', ['notifications' => $request->user()->notifications()->paginate(15)]);
    }

    public function read(Request $request, string $notification)
    {
        $record = $request->user()->notifications()->findOrFail($notification);
        Gate::authorize('read', $record);
        $record->markAsRead();

        return to_route('bookings.show', $record->data['booking_id']);
    }
}
