<?php

namespace App\Http\Requests;

use App\Rules\AccountPassword;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MasterDataRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->route()->defaults['resource'] === 'accounts' && is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    public function authorize(): bool
    {
        $user = $this->route('account');

        return $user ? Gate::allows('manage-account', $user) : Gate::allows('admin');
    }

    public function rules(): array
    {
        $resource = $this->route()->defaults['resource'];
        $record = $this->route('record') ?? $this->route('account');
        $identity = [
            'name' => 'required|string|max:120',
            'active' => 'required|boolean',
        ];

        return match ($resource) {
            'buildings', 'rooms' => $identity + [
                'code' => ['required', 'alpha_dash:ascii', 'max:30', Rule::unique($resource)->ignore($record?->id)],
                'description' => 'nullable|string|max:2000',
            ] + ($resource === 'rooms' ? [
                'building_id' => 'required|integer|exists:buildings,id', 'floor' => 'required|string|max:20',
                'type' => 'required|in:ruang,laboratorium', 'capacity' => 'required|integer|min:1|max:100000',
                'equipment' => 'nullable|string|max:1000',
            ] : []),
            'blocks' => [
                'room_id' => 'required|integer|exists:rooms,id', 'starts_at' => 'required|date_format:Y-m-d\TH:i',
                'ends_at' => 'required|date_format:Y-m-d\TH:i|after:starts_at', 'reason' => 'required|string|max:500',
            ],
            'accounts' => $identity + [
                'email' => ['required', 'email', 'max:254', Rule::unique('users')->ignore($record?->id)],
                'role' => 'prohibited',
            ] + ($record ? [] : ['password' => AccountPassword::rules()]),
        };
    }
}
