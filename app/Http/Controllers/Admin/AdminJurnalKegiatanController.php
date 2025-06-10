<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\User;
use Carbon\Carbon;
use App\Http\Requests\Admin\UpdateJurnalRequest;

class AdminJurnalKegiatanController extends Controller
{
    public function index()
    {
        // Fetch users with journals
        $users = User::has('jurnals')->get();
        return view('layouts.admin.admin-daftar-jurnal-kegiatan', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $perencanaan = $user->perencanaan;

        if (!$perencanaan) {
            return view('layouts.admin.admin-data-jurnal-kegiatan', ['message' => 'User belum memiliki perencanaan.']);
        }

        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);

        $daysBetween = $startDate->diffInDays($endDate);
        $weeks = intdiv($daysBetween, 7);
        if ($daysBetween % 7 != 0) {
            $weeks++;
        }

        $jurnals = [];

        for ($i = 0; $i < $weeks; $i++) {
            $startOfWeek = $startDate->copy()->addDays($i * 7);
            $endOfWeek = $startOfWeek->copy()->addDays(6);

            if ($endOfWeek->gt($endDate)) {
                $endOfWeek = $endDate;
            }

            $jurnal = Jurnal::where('user_id', $user->id)
                ->where('pekan_ke', $i + 1)
                ->first();

            $jurnals[] = [
                'pekan_ke' => $i + 1,
                'tanggal_mulai' => $startOfWeek,
                'tanggal_akhir' => $endOfWeek,
                'bulan' => $startOfWeek->format('F Y'),
                'task' => $jurnal ? $jurnal->task : null,
                'jurnal_id' => $jurnal ? $jurnal->id : null,
            ];
        }

        return view('layouts.admin.admin-data-jurnal-kegiatan', compact('user', 'jurnals'));
    }

    public function showDetail($id)
    {
        $jurnal = Jurnal::with('user')->findOrFail($id);
        $user = $jurnal->user;
        return view('layouts.admin.admin-detail-jurnal-kegiatan', compact('jurnal', 'user'));
    }

    public function edit($id)
    {
        $jurnal = Jurnal::with('user')->findOrFail($id);
        return view('layouts.admin.admin-edit-jurnal-kegiatan', compact('jurnal'));
    }

    public function update(UpdateJurnalRequest $request, $id)
    {
        $jurnal = Jurnal::findOrFail($id);

        $jurnal->update([
            'task' => $request->task,
            'status' => Jurnal::STATUS_PENDING, // Reset status to pending
            'reviewer_comment' => null // Clear any previous reviewer comments
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Log Kegiatan berhasil diperbarui dan status kembali ke "Belum verifikasi"',
                'redirect' => route('admin-detail-jurnal-kegiatan', $jurnal->id)
            ]);
        }

        return redirect()->route('admin-detail-jurnal-kegiatan', $jurnal->id)
            ->with('success', 'Log Kegiatan berhasil diperbarui dan status kembali ke "Belum verifikasi"');
    }


    public function destroy($id)
    {
        $jurnal = Jurnal::findOrFail($id);
        $user_id = $jurnal->user_id;
        $jurnal->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Log Kegiatan berhasil dihapus'
            ]);
        }

        return redirect()->route('admin-data-jurnal-kegiatan', $user_id)
            ->with('success', 'Log Kegiatan berhasil dihapus');
    }
}
