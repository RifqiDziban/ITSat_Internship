<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\Perencanaan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserJurnalKegiatanController extends Controller
{
    public function index()
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        if (!$perencanaan) {
            return view('layouts.user.user-jurnal-kegiatan', [
                'message' => 'Lengkapi perencanaan terlabih dahulu untuk mengakses menu ini.',
            ]);
        }

        $startDate = Carbon::parse($perencanaan->tanggal_mulai)->setTimezone('Asia/Jakarta')->startOfDay();
        $endDate = Carbon::parse($perencanaan->tanggal_akhir)->setTimezone('Asia/Jakarta')->endOfDay();

        $daysBetween = $startDate->diffInDays($endDate);
        $weeks = intdiv($daysBetween, 7);
        if ($daysBetween % 7 != 0) {
            $weeks++;
        }

        $jurnals = [];
        $currentDate = Carbon::now('Asia/Jakarta');

        for ($i = 0; $i < $weeks; $i++) {
            $startOfWeek = $startDate->copy()->addDays($i * 7);
            $endOfWeek = $startOfWeek->copy()->addDays(6)->endOfDay();

            if ($endOfWeek->gt($endDate)) {
                $endOfWeek = $endDate;
            }

            $jurnal = Jurnal::where('user_id', auth()->id())
                ->where('pekan_ke', $i + 1)
                ->first();

            // Periksa apakah tanggal saat ini berada dalam rentang minggu ini
            $isCurrentWeek = $currentDate->between($startOfWeek, $endOfWeek);
            $isPastWeek = $currentDate->gt($endOfWeek);

            $action = 'Tidak Bisa Diisi';
            if ($isCurrentWeek) {
                $action = $jurnal ? 'Edit' : 'Isi';
            } elseif ($isPastWeek) {
                $action = $jurnal ? 'Edit' : 'Isi';
            }

            $jurnals[] = [
                'pekan_ke' => $i + 1,
                'tanggal_mulai' => $startOfWeek,
                'tanggal_akhir' => $endOfWeek,
                'bulan' => $startOfWeek->format('F Y'),
                'perencanaan_id' => $perencanaan->id,
                'jurnal_id' => $jurnal ? $jurnal->id : null,
                'status' => $jurnal ? $jurnal->status : null, // Add this line
                'action' => $action,
                'task' => $jurnal ? $jurnal->task : null,
                'is_current' => $isCurrentWeek,
                'is_past' => $isPastWeek
            ];
        }

        return view('layouts.user.user-jurnal-kegiatan', compact('jurnals'));
    }

    public function add($id, $pekan)
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);

        $startOfWeek = $startDate->copy()->addDays(($pekan - 1) * 7);
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        if ($endOfWeek->gt($endDate)) {
            $endOfWeek = $endDate;
        }


        return view('layouts.user.user-add-jurnal-kegiatan', [
            'perencanaan' => $perencanaan,
            'pekan' => $pekan,
            'tanggal_mulai' => $startOfWeek,
            'tanggal_akhir' => $endOfWeek,
        ]);
    }

    public function edit(Jurnal $jurnal)
    {
        // Verify the journal belongs to the current user
        if ($jurnal->user_id !== auth()->id()) {
            abort(403);
        }

        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        return view('layouts.user.user-edit-jurnal-kegiatan', [
            'jurnal' => $jurnal,
            'perencanaan' => $perencanaan,
            'pekan' => $jurnal->pekan_ke,
            'tanggal_mulai' => Carbon::parse($jurnal->tanggal_mulai),
            'tanggal_akhir' => Carbon::parse($jurnal->tanggal_akhir)
        ]);
    }
    public function store(Request $request)
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        $request->validate([
            'pekan' => 'required|numeric',
            'task' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date'
        ]);

        Jurnal::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'pekan_ke' => $request->pekan
            ],
            [
                'perencanaan_id' => $perencanaan->id,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_akhir' => $request->tanggal_akhir,
                'task' => $request->task,
                'status' => Jurnal::STATUS_PENDING,
                'reviewer_comment' => null
            ]
        );

        return redirect()->route('user-jurnal-kegiatan')->with('success', 'Jurnal berhasil disimpan');
    }

    public function update(Request $request, Jurnal $jurnal)
    {
        if ($jurnal->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'task' => 'required|string',
            'pekan' => 'required|numeric',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date'
        ]);

        // Jika status sebelumnya ditolak, reset ke pending
        $newStatus = $jurnal->status === Jurnal::STATUS_REJECTED ?
            Jurnal::STATUS_PENDING :
            $jurnal->status;

        $jurnal->update([
            'task' => $validated['task'],
            'pekan_ke' => $validated['pekan'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_akhir' => $validated['tanggal_akhir'],
            'status' => $newStatus,
            'reviewer_comment' => $newStatus === Jurnal::STATUS_PENDING ? null : $jurnal->reviewer_comment
        ]);

        $message = $newStatus === Jurnal::STATUS_PENDING ?
            'Jurnal berhasil diperbarui dan status kembali ke "Belum verifikasi"' :
            'Jurnal berhasil diperbarui';

        return redirect()->route('user-jurnal-kegiatan')->with('success', $message);
    }


    public function detail($id, $pekan)
    {

        $jurnal = Jurnal::where('perencanaan_id', $id)
            ->where('pekan_ke', $pekan)
            ->first();
        if (!$jurnal) {
            return redirect()->route('user-jurnal-kegiatan')->with('error', 'Jurnal tidak ditemukan');
        }
        return view('layouts.user.user-detail-jurnal-kegiatan', compact('jurnal'));
    }
}
