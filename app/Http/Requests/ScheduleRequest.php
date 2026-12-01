<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi tambah dan ubah jadwal.
 * Online wajib punya link meeting, tatap muka wajib punya lokasi.
 */
class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi middleware role:admin di routes/web.php
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'topik' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'mode' => ['required', 'in:online,tatap_muka'],
            'lokasi' => ['required_if:mode,tatap_muka', 'nullable', 'string', 'max:150'],
            'link_meeting' => ['required_if:mode,online', 'nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Kelas wajib dipilih.',
            'course_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'topik.required' => 'Topik pertemuan wajib diisi.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai harus JJ:MM.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai harus JJ:MM.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'mode.required' => 'Mode kelas wajib dipilih.',
            'mode.in' => 'Mode harus online atau tatap muka.',
            'lokasi.required_if' => 'Lokasi wajib diisi untuk kelas tatap muka.',
            'link_meeting.required_if' => 'Link meeting wajib diisi untuk kelas online.',
            'link_meeting.url' => 'Link meeting harus berupa URL yang valid (diawali https://).',
        ];
    }

    /**
     * Data siap simpan: kolom yang tidak relevan dengan mode dikosongkan.
     *
     * @return array<string, mixed>
     */
    public function scheduleData(): array
    {
        $data = $this->validated();

        if ($data['mode'] === 'online') {
            $data['lokasi'] = null;
        } else {
            $data['link_meeting'] = null;
        }

        return $data;
    }
}
