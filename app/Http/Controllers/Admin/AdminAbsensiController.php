<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Perencanaan;
use App\Models\User;
use App\Http\Requests\Admin\UpdateAdminAbsensiRequest;

class AdminAbsensiController extends Controller
{
    public function index($userId = null)
    {
        if ($userId) {
            $absensis = Absensi::where('user_id', $userId)
                ->with(['user', 'perencanaan'])
                ->orderBy('tanggal', 'asc')
                ->get();
        } else {
            $absensis = Absensi::with(['user', 'perencanaan'])
                ->orderBy('tanggal', 'asc')
                ->get();
        }

        return view('layouts.admin.admin-data-absensi', compact('absensis'));
    }

    public function edit($id)
    {
        $absensi = Absensi::with('perencanaan')->findOrFail($id);
        return view('layouts.admin.admin-edit-absensi', compact('absensi'));
    }

    public function update(UpdateAdminAbsensiRequest $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $data = [
            'perencanaan_id' => $request->perencanaan_id,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'catatan' => $request->keterangan !== 'Hadir' ? $request->catatan : null,
        ];

        if ($request->keterangan === 'Hadir') {
            $data['jam_masuk'] = $request->jam_masuk;
            $data['jam_keluar'] = $request->jam_keluar;
        } else {
            $data['jam_masuk'] = null;
            $data['jam_keluar'] = null;
        }

        $absensi->update($data);

        return redirect()->route('admin-data-absensi', ['userId' => $absensi->user_id])
            ->with('success', 'Absensi berhasil diperbarui');
    }


    public function destroy($id, $userId)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('admin-data-absensi', ['userId' => $userId])
            ->with('success', 'Absensi berhasil dihapus');
    }

    public function dataAbsen()
    {
        $users = User::has('absensis')->with('profile')->get();
        return view('layouts.admin.admin-daftar-absensi', compact('users'));
    }

    public function show($id)
    {
        $absensis = Absensi::where('user_id', $id)
            ->with('perencanaan')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('admin-data-absensi', compact('absensis'));
    }

    public function downloadAbsensiRekap($userId)
    {
        $user = User::with(['profile', 'perencanaan'])->findOrFail($userId);

        // Ambil data absensi berdasarkan periode magang
        $absensis = Absensi::where('user_id', $userId)
            ->whereBetween('tanggal', [
                $user->perencanaan->tanggal_mulai,
                $user->perencanaan->tanggal_akhir
            ])
            ->orderBy('tanggal', 'asc')
            ->get();

        // Load Dompdf
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);

        // Render view to HTML
        $html = view('layouts.admin.admin-rekap-absensi-pdf', compact('user', 'absensis'))->render();
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to Browser
        return $dompdf->stream('rekap_absensi_' . $user->name . '.pdf');
    }
}
