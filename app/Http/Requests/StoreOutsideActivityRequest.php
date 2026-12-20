<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOutsideActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'hours_per_day' => ['required', 'numeric', 'min:0.25', 'max:24'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('Nama kegiatan wajib diisi.'),
            'start_date.required' => __('Tanggal mulai wajib diisi.'),
            'end_date.required' => __('Tanggal selesai wajib diisi.'),
            'end_date.after_or_equal' => __('Tanggal selesai tidak boleh sebelum tanggal mulai.'),
            'hours_per_day.required' => __('Isi jam per hari.'),
            'hours_per_day.min' => __('Minimal 0,25 jam per hari.'),
            'hours_per_day.max' => __('Maksimal 24 jam per hari.'),
        ];
    }
}