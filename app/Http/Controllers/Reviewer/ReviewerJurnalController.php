<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReviewerJurnalController extends Controller
{
    public function index()
    {
        // Fetch users with journals
        $users = User::has('jurnals')->get();
        return view('layouts.reviewer.v-daftar-jurnal', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $perencanaan = $user->perencanaan;

        if (!$perencanaan) {
            return view('layouts.reviewer.v-data-jurnal-kegiatan', ['message' => 'User belum memiliki perencanaan.']);
        }

        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);

        // Kelompokkan jurnal berdasarkan bulan
        $jurnalsPerBulan = [];
        $currentDate = $startDate->copy();

        while ($currentDate <= $endDate) {
            $bulan = $currentDate->format('F Y');
            $startOfMonth = $currentDate->copy()->startOfMonth();
            $endOfMonth = $currentDate->copy()->endOfMonth();

            // Jika endOfMonth melebihi tanggal akhir perencanaan
            if ($endOfMonth->gt($endDate)) {
                $endOfMonth = $endDate;
            }

            $jurnals = Jurnal::where('user_id', $user->id)
                ->whereBetween('tanggal_mulai', [$startOfMonth, $endOfMonth])
                ->orderBy('pekan_ke')
                ->get();

            if ($jurnals->isNotEmpty()) {
                $jurnalsPerBulan[] = [
                    'bulan' => $bulan,
                    'tanggal_mulai' => $startOfMonth,
                    'tanggal_akhir' => $endOfMonth,
                    'jurnals' => $jurnals,
                ];
            }

            $currentDate->addMonth();
        }

        return view('layouts.reviewer.v-data-jurnal-kegiatan', compact('user', 'jurnalsPerBulan'));
    }

    public function showDetail($id)
    {
        $jurnal = Jurnal::with('user')->findOrFail($id);
        $user = $jurnal->user;

        // Ambil bulan dan tahun dari jurnal yang diklik
        $bulanTahun = Carbon::parse($jurnal->tanggal_mulai)->format('Y-m');
        $startOfMonth = Carbon::parse($bulanTahun)->startOfMonth();
        $endOfMonth = Carbon::parse($bulanTahun)->endOfMonth();

        // Ambil semua jurnal milik user ini dalam bulan tersebut
        $jurnalsBulanan = Jurnal::where('user_id', $user->id)
            ->whereBetween('tanggal_mulai', [$startOfMonth, $endOfMonth])
            ->orderBy('pekan_ke')
            ->get();

        // Kelompokkan jurnal berdasarkan pekan
        $jurnalsByWeek = $jurnalsBulanan->groupBy('pekan_ke');

        // Ambil perencanaan user untuk konteks tanggal
        $perencanaan = $user->perencanaan;

        return view('layouts.reviewer.v-detail-jurnal-kegiatan', compact('jurnal', 'user', 'jurnalsByWeek', 'perencanaan', 'startOfMonth', 'endOfMonth'));
    }

    public function addComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string',
            'status' => 'required|in:approved,rejected'
        ]);

        $jurnal = Jurnal::findOrFail($id);
        $jurnal->update([
            'reviewer_comment' => $request->comment,
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan');
    }
}
