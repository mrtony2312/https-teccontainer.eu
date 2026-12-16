<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'receipt' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,heic,heif', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'receipt.required' => __('Seleccione el justificante de la transferencia (PDF o foto).'),
            'receipt.mimes' => __('El justificante debe ser un PDF o una foto (JPG, PNG, WEBP o HEIC).'),
            'receipt.max' => __('El justificante no puede superar los 10 MB.'),
            'receipt.uploaded' => __('El justificante no puede superar los 10 MB.'),
        ];
    }
}
