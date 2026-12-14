<?php

namespace App\Http\Requests;

class UpdateTaskRequest extends StoreTaskRequest
{
    /** Cek hak akses lewat TaskPolicy sebelum validasi dijalankan. */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('task'));
    }
}