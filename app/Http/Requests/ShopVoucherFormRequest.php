<?php

namespace App\Http\Requests;

use App\Support\Captcha;
use Illuminate\Foundation\Http\FormRequest;

class ShopVoucherFormRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:64'],
            ...Captcha::rules(),
        ];
    }
}
