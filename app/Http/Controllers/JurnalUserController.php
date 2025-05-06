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
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        if (!$perencanaan) {
            return view('layouts.user.jurnal-user', ['message' => 'Belum ada perencanaan yang tersedia.']);
        }


        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);


        $daysBetween = $startDate->diffInDays($endDate);
        $weeks = intdiv($daysBetween, 7);
        if ($daysBetween % 7 != 0) {
            $weeks++;
        }

        $jurnals = [];
        $currentDate = Carbon::now();


        for ($i = 0; $i < $weeks; $i++) {

            $startOfWeek = $startDate->copy()->addDays($i * 7);

            $endOfWeek = $startOfWeek->copy()->addDays(6);


            if ($endOfWeek->gt($endDate)) {
                $endOfWeek = $endDate;
            }


            $jurnal = Jurnal::where('user_id', auth()->id())
                            ->where('pekan_ke', $i + 1)
                            ->first();

            $actionStatus = '';
            if ($currentDate->between($startOfWeek, $endOfWeek)) {
                $actionStatus = $jurnal ? 'Edit' : 'Isi';
            } else {
                $actionStatus = 'Tidak Bisa Diisi';
            }


            $jurnals[] = [
                'pekan_ke' => $i + 1,
                'tanggal_mulai' => $startOfWeek,
                'tanggal_akhir' => $endOfWeek,
                'bulan' => $startOfWeek->format('F Y'),
                'perencanaan_id' => $perencanaan->id,
                'action' => $actionStatus,
                'task' => $jurnal ? $jurnal->task : null,
            ];
        }


        return view('layouts.user.jurnal-user', compact('jurnals'));
    }


    public function store(Request $request)
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();


        $jurnal = Jurnal::where('user_id', auth()->id())
                        ->where('pekan_ke', $request->pekan)
                        ->first();

        if ($jurnal) {

            $jurnal->update([
                'task' => $request->task,
            ]);
        } else {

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
        $jurnal = Jurnal::find($id);

        if ($jurnal) {

            $jurnal->update([
                'task' => $request->task,
            ]);
        }

        return redirect()->route('jurnal-user');
    }

    public function detail($id, $pekan)
    {

        $jurnal = Jurnal::where('perencanaan_id', $id)
                        ->where('pekan_ke', $pekan)
                        ->first();
        if (!$jurnal) {
            return redirect()->route('jurnal-user')->with('error', 'Jurnal tidak ditemukan');
        }
        return view('layouts.user.detail-jurnal', compact('jurnal'));
    }

    public function create($id, $pekan)
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);


        $startOfWeek = $startDate->copy()->addDays(($pekan - 1) * 7);
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        if ($endOfWeek->gt($endDate)) {
            $endOfWeek = $endDate;
        }


        return view('layouts.user.add-jurnal-user', [
            'perencanaan' => $perencanaan,
            'pekan' => $pekan,
            'tanggal_mulai' => $startOfWeek,
            'tanggal_akhir' => $endOfWeek,
        ]);
    }
}
