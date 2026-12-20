<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void {
    if (! $this->filled('weekly_capacity_hours')) {
        $this->merge([
            'weekly_capacity_hours' => $this->user()?->weekly_capacity_hours ?? 20,
        ]);
    }}
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'weekly_capacity_hours' => ['required', 'integer', 'min:1', 'max:80'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'avatar.image' => __('Foto harus berupa gambar JPG, PNG, atau WebP.'),
            'avatar.mimes' => __('Foto harus berupa gambar JPG, PNG, atau WebP.'),
            'avatar.max' => __('Ukuran foto maksimal 2 MB.'),
        ];
    }
}
