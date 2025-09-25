<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class FlatUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'flat_number'   => ['required','string','max:50'],
            'owner_name'    => ['required','string','max:100'],
            'owner_contact' => ['required','string','max:50'],
            'owner_email'   => ['nullable','email','max:100'],
        ];
    }
}
