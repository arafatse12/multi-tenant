<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class BillStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'flat_id'          => ['required','exists:flats,id'],
            'bill_category_id' => ['required','exists:bill_categories,id'],
            'month'            => ['required','date_format:Y-m'],
            'amount'           => ['required','numeric','min:0'],
            'notes'            => ['nullable','string','max:1000'],
        ];
    }
}
