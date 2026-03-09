<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique(User::class)->ignore(Auth::id()),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,10}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'photo' => [
                'nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048',
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Format nomor telepon tidak valid (Gunakan 08xx atau +628xx).',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
            'photo.dimensions' => 'Dimensi foto harus antara 100x100 hingga 2000x2000 pixel.',
        ];
    }
}