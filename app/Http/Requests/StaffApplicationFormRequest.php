<?php

namespace App\Http\Requests;

use App\Support\Captcha;
use Illuminate\Foundation\Http\FormRequest;

class StaffApplicationFormRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'min:10', 'max:5000'],
            ...Captcha::rules(),
        ];
    }

    public function authorize(): bool
    {
        return $this->user() !== null;
    }
}
