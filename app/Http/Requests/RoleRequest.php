<?php

namespace App\Http\Requests;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = auth()->user();

        if ($user === null) {
            return false;
        }

        $role = $this->route('role');

        if ($this->isMethod('POST')) {
            return $user->can('create', Role::class);
        }

        if ($role instanceof Role) {
            return $user->can($this->isMethod('DELETE') ? 'delete' : 'update', $role);
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $role = $this->route('role');
        $uniqueName = Rule::unique('roles', 'name')
            ->where('tenant_id', $this->user()?->tenant_id);

        if ($role instanceof Role) {
            $uniqueName->ignore($role->id);
        }

        return [
            'name' => [
                'required',
                'string',
                'max:50',
                $uniqueName,
            ],
        ];
    }
}
