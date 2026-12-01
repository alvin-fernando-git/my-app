<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi tambah dan ubah kelas les (termasuk daftar mahasiswa peserta).
 */
class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi middleware role:admin di routes/web.php
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kelas wajib diisi.',
            'teacher_id.required' => 'Dosen pengampu wajib dipilih.',
            'teacher_id.exists' => 'Dosen yang dipilih tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus aktif atau nonaktif.',
            'student_ids.*.exists' => 'Ada mahasiswa yang dipilih tidak ditemukan.',
        ];
    }
}
