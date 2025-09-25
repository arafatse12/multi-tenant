<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OwnerUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $ownerId = $this->route('owner')->id ?? null;

        return [
            'name'  => ['required','string','max:100'],
            'email' => ['required','email','unique:users,email,'.$ownerId],
        ];
    }
}
