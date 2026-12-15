<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKesehatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'air_minum' => ['required', 'integer', 'min:0', 'max:100'],
            'jam_tidur' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'olahraga_jam' => ['required', 'integer', 'min:0', 'max:24'],
            'olahraga_menit' => ['required', 'integer', 'min:0', 'max:59'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
