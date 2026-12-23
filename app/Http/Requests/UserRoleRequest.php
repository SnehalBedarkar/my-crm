<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser instanceof User
            && (bool) $this->user()?->can('assignRoles', $targetUser);
    }

    public function rules(): array
    {
        return [
            'role_ids' => ['present', 'array'],
            'role_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('roles', 'id')->where(
                    fn ($query) => $query
                        ->where('tenant_id', $this->user()?->tenant_id)
                        ->where('is_active', true)
                        ->whereNull('deleted_at')
                ),
            ],
        ];
    }
}
