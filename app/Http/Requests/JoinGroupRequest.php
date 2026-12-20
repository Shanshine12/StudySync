<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JoinGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Rapikan input: hapus spasi dan ubah ke huruf besar.
        $this->merge([
            'invite_code' => strtoupper(trim((string) $this->input('invite_code'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'invite_code' => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'invite_code.required' => __('Kode undangan wajib diisi.'),
        ];
    }
}
