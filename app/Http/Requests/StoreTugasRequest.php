<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'prioritas' => ['required', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'deadline' => ['nullable', 'date_format:Y-m-d'],
            'waktu_deadline' => ['nullable', 'date_format:H:i'],
        ];
    }
}
