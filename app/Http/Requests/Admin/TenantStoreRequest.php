<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TenantStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['required','string','max:100'],
            'contact'     => ['required','string','max:50'],
            'email'       => ['required','email','unique:tenants,email'],
            'building_id' => ['required','exists:buildings,id'],
        ];
    }
}
