<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReverseGeocodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'latitude.required' => 'Koordinat lintang wajib dikirim.',
            'latitude.numeric' => 'Koordinat lintang tidak valid.',
            'latitude.between' => 'Koordinat lintang tidak valid.',
            'longitude.required' => 'Koordinat bujur wajib dikirim.',
            'longitude.numeric' => 'Koordinat bujur tidak valid.',
            'longitude.between' => 'Koordinat bujur tidak valid.',
        ];
    }
}
