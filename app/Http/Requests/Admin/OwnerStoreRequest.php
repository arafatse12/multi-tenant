<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OwnerStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'          => ['required','string','max:100'],
            'email'         => ['required','email','unique:users,email'],
            'password'      => ['required','string','min:8'],
            'building_name' => ['required','string','max:150'],
        ];
    }
}
