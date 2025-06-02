<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserAbsensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'perencanaan_id' => 'required|exists:perencanaans,id',
            'tanggal' => 'required|date',
            'keterangan' => 'required|in:Hadir,Sakit,Izin',
            'jam_masuk' => 'required_if:keterangan,Hadir|nullable|date_format:H:i',
            'jam_keluar' => [
                'required_if:keterangan,Hadir',
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    $jamMasuk = $this->jam_masuk;
                    if ($this->keterangan === 'Hadir' && $value && $jamMasuk && $value <= $jamMasuk) {
                        $fail('Jam keluar harus setelah jam masuk');
                    }
                }
            ],
            'catatan' => 'required_if:keterangan,Sakit,Izin|nullable|string|max:2000'
        ];
    }
}
