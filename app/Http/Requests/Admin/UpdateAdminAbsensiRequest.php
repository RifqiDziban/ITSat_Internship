<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAdminAbsensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // sesuaikan jika kamu pakai policy
    }

    public function rules(): array
    {
        return [
            'perencanaan_id' => 'required|exists:perencanaans,id',
            'tanggal' => 'required|date',
            'keterangan' => 'required|in:Hadir,Sakit,Izin',
            'jam_masuk' => 'required_if:keterangan,Hadir|nullable|date_format:H:i',
            'jam_keluar' => 'required_if:keterangan,Hadir|nullable|date_format:H:i',
            'catatan' => 'required_if:keterangan,Sakit,Izin|nullable|string|max:2000',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            if (
                $this->keterangan === 'Hadir' &&
                $this->filled('jam_masuk') &&
                $this->filled('jam_keluar') &&
                $this->jam_keluar <= $this->jam_masuk
            ) {
                $validator->errors()->add('jam_keluar', 'Jam keluar harus setelah jam masuk.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'perencanaan_id.required' => 'Perencanaan wajib dipilih.',
            'perencanaan_id.exists' => 'Perencanaan tidak ditemukan.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'keterangan.required' => 'Keterangan wajib dipilih.',
            'jam_masuk.required_if' => 'Jam masuk wajib diisi jika hadir.',
            'jam_keluar.required_if' => 'Jam keluar wajib diisi jika hadir.',
            'jam_keluar.date_format' => 'Format jam keluar harus H:i.',
            'catatan.required_if' => 'Catatan wajib diisi jika tidak hadir.',
        ];
    }
}
