<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Perencanaan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JurnalUserController extends Controller
{
        public function index()
    {
        // Mendapatkan data perencanaan user yang sedang login
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        if (!$perencanaan) {
            return view('layouts.user.jurnal-user', ['message' => 'Belum ada perencanaan yang tersedia.']);
        }

        // Menghitung pekan berdasarkan tanggal mulai dan tanggal akhir
        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);

        // Menghitung jumlah pekan, setiap pekan harus 7 hari
        $daysBetween = $startDate->diffInDays($endDate);  // Jumlah hari antara tanggal mulai dan tanggal akhir
        $weeks = intdiv($daysBetween, 7);  // Menghitung jumlah pekan penuh
        if ($daysBetween % 7 != 0) {
            $weeks++;  // Tambah 1 pekan jika ada sisa hari yang tidak genap 7 hari
        }

        $jurnals = [];
        $currentDate = Carbon::now(); // Mendapatkan tanggal saat ini

        // Loop untuk setiap pekan
        for ($i = 0; $i < $weeks; $i++) {
            // Tentukan tanggal mulai pekan ke-$i
            $startOfWeek = $startDate->copy()->addDays($i * 7);
            // Tentukan tanggal akhir pekan ke-$i (7 hari setelah tanggal mulai)
            $endOfWeek = $startOfWeek->copy()->addDays(6);

            // Jika tanggal akhir lebih dari tanggal akhir perencanaan, batasi ke tanggal akhir perencanaan
            if ($endOfWeek->gt($endDate)) {
                $endOfWeek = $endDate;
            }

            // Cek apakah jurnal sudah ada untuk pekan ini
            $jurnal = Jurnal::where('user_id', auth()->id())
                            ->where('pekan_ke', $i + 1)
                            ->first();

            $actionStatus = '';
            if ($currentDate->between($startOfWeek, $endOfWeek)) {
                $actionStatus = $jurnal ? 'Edit' : 'Isi';
            } else {
                $actionStatus = 'Tidak Bisa Diisi'; // Disable if outside the week
            }

            // Buat array jurnal sesuai dengan jumlah pekan
            $jurnals[] = [
                'pekan_ke' => $i + 1,
                'tanggal_mulai' => $startOfWeek,
                'tanggal_akhir' => $endOfWeek,
                'bulan' => $startOfWeek->format('F Y'),
                'perencanaan_id' => $perencanaan->id,
                'action' => $actionStatus,
                'task' => $jurnal ? $jurnal->task : null, // Mengirimkan data task
            ];
        }

        // Mengirimkan data ke view
        return view('layouts.user.jurnal-user', compact('jurnals'));
    }


    public function store(Request $request)
    {
        // Ambil data perencanaan untuk user yang sedang login
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        // Cek apakah jurnal sudah ada untuk pekan ini
        $jurnal = Jurnal::where('user_id', auth()->id())
                        ->where('pekan_ke', $request->pekan)
                        ->first();

        if ($jurnal) {
            // Jika jurnal sudah ada, lakukan update
            $jurnal->update([
                'task' => $request->task,
            ]);
        } else {
            // Jika jurnal belum ada, buat data baru
            Jurnal::create([
                'user_id' => auth()->id(),
                'perencanaan_id' => $perencanaan->id,
                'pekan_ke' => $request->pekan,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_akhir' => $request->tanggal_akhir,
                'task' => $request->task,
            ]);
        }

        return redirect()->route('jurnal-user');
    }

    public function update(Request $request, $id, $pekan)
    {
        // Update data jurnal berdasarkan id
        $jurnal = Jurnal::find($id);

        if ($jurnal) {
            // Update task jika jurnal ditemukan
            $jurnal->update([
                'task' => $request->task,
            ]);
        }

        return redirect()->route('jurnal-user');
    }

    public function detail($id, $pekan)
    {
        // Menemukan jurnal berdasarkan perencanaan_id dan pekan_ke
        $jurnal = Jurnal::where('perencanaan_id', $id)
                        ->where('pekan_ke', $pekan)
                        ->first();

        if (!$jurnal) {
            return redirect()->route('jurnal-user')->with('error', 'Jurnal tidak ditemukan');
        }

        // Mengirim data jurnal ke view
        return view('layouts.user.detail-jurnal', compact('jurnal'));
    }



    public function create($id, $pekan)
    {
        // Retrieve the perencanaan data for the logged-in user
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        // Calculate the start and end dates of the selected week
        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);

        // Calculate the date range for the specified "pekan"
        $startOfWeek = $startDate->copy()->addDays(($pekan - 1) * 7);
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        if ($endOfWeek->gt($endDate)) {
            $endOfWeek = $endDate;
        }

        // Pass the values to the view
        return view('layouts.user.add-jurnal-user', [
            'perencanaan' => $perencanaan,
            'pekan' => $pekan,
            'tanggal_mulai' => $startOfWeek,
            'tanggal_akhir' => $endOfWeek,
        ]);
    }
}
