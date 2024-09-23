<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Set to true if no authorization logic is required
    }

    public function rules(): array
    {
        return [
            'role_name' => 'required|unique:roles,role_name,' . $this->role,
            'role_slug' => 'required|in:admin,school_admin,teacher,student,parent',
            'description' => 'nullable|string',
        ];
    }

}

