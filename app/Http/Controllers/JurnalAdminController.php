<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JurnalAdminController extends Controller
{
    // Show the journal list for a user
    public function index()
    {
        // Fetch users with journals
        $users = User::has('jurnals')->get();
        return view('layouts.admin.data-jurnal-admin', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $perencanaan = $user->perencanaan;

        if (!$perencanaan) {
            return view('layouts.admin.list-jurnal-admin', ['message' => 'User belum memiliki perencanaan.']);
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

        return view('layouts.admin.list-jurnal-admin', compact('user', 'jurnals'));
    }

    // Show the journal details for admin
    public function showDetail($id)
    {
        $jurnal = Jurnal::with('user')->findOrFail($id);
        $user = $jurnal->user;
        return view('layouts.admin.detail-jurnal-admin', compact('jurnal', 'user'));
    }
}
