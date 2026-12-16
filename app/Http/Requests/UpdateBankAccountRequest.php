<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBankAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'holder' => ['nullable', 'string', 'max:190'],
            'iban' => ['required', 'string', 'min:15', 'max:34', 'regex:/^[A-Z]{2}[0-9A-Z]+$/'],
            'bic' => ['nullable', 'string', 'max:11', 'regex:/^[A-Z0-9]*$/'],
            'bank_name' => ['nullable', 'string', 'max:190'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'iban.required' => __('Indique el IBAN de la cuenta bancaria.'),
            'iban.regex' => __('El IBAN debe empezar por el código de país (por ejemplo IT) y no contener espacios.'),
            'bic.regex' => __('El BIC / SWIFT solo puede contener letras y números.'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $iban = preg_replace('/\s+/', '', (string) $this->input('iban', '')) ?? '';
        $bic = preg_replace('/\s+/', '', (string) $this->input('bic', '')) ?? '';

        $this->merge([
            'iban' => strtoupper($iban),
            'bic' => $bic !== '' ? strtoupper($bic) : null,
            'holder' => filled($this->input('holder')) ? trim((string) $this->input('holder')) : null,
            'bank_name' => filled($this->input('bank_name')) ? trim((string) $this->input('bank_name')) : null,
        ]);
    }
}
