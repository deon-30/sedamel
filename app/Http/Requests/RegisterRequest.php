<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Publik bisa register
    }

    public function rules(): array
    {
        return [
            'username'      => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'no_hp'         => ['required', 'string', 'max:20'],
            'alamat'        => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.unique'     => 'Username sudah digunakan.',
            'email.unique'        => 'Email sudah terdaftar.',
            'password.min'        => 'Password minimal 8 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required'      => 'Nomor HP wajib diisi.',
        ];
    }
}
