<?php

namespace App\Http\Requests;

use App\Actions\Fortify\Rules\PasswordValidationRules;
use App\Rules\CurrentPasswordRule;
use App\Support\Captcha;
use Illuminate\Foundation\Http\FormRequest;

class PasswordSettingsFormRequest extends FormRequest
{
    use PasswordValidationRules;

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', new CurrentPasswordRule],
            'password' => $this->passwordRules(),
            ...Captcha::rules(),
        ];
    }
}
