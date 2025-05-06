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
        $user = User::with('jurnals.komentar')->findOrFail($id);  // Ensure we are loading the 'komentar' relationship

        $perencanaan = $user->perencanaan;
        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);

        $weeks = intdiv($startDate->diffInDays($endDate), 7) + ($startDate->diffInDays($endDate) % 7 ? 1 : 0);
        $jurnals = [];
        $currentDate = Carbon::now();

        for ($i = 0; $i < $weeks; $i++) {
            $startOfWeek = $startDate->copy()->addDays($i * 7);
            $endOfWeek = $startOfWeek->copy()->addDays(6);
            if ($endOfWeek->gt($endDate)) $endOfWeek = $endDate;

            $jurnal = Jurnal::where('user_id', $user->id)->where('pekan_ke', $i + 1)->first();

            // Adjust the action logic based on the current date
            $actionStatus = '';

            if ($currentDate->between($startOfWeek, $endOfWeek) ||
                ($i == 0 && $currentDate->isToday())) {
                $actionStatus = $jurnal ? 'Edit' : 'Isi';
            } else {
                $actionStatus = 'Tidak Bisa Diisi';
            }

            // Check if the jurnal object is not null and if 'komentar' is not null
            $firstComment = null;
            if ($jurnal && $jurnal->komentar) {
                $firstComment = $jurnal->komentar->first();  // Retrieve the first comment
            }

            $jurnals[] = [
                'pekan_ke' => $i + 1,
                'tanggal_mulai' => $startOfWeek,
                'tanggal_akhir' => $endOfWeek,
                'bulan' => $startOfWeek->format('F Y'),
                'action' => $actionStatus,
                'task' => $jurnal ? $jurnal->task : null,
                'jurnal_id' => $jurnal ? $jurnal->id : null,
                'komentar' => $firstComment,  // Store the first comment or null if none exists
            ];
        }

        return view('layouts.admin.list-jurnal-admin', compact('user', 'jurnals'));
    }

    // Show the journal details for admin
    public function showDetail($id)
    {
        $jurnal = Jurnal::with('komentar', 'user')->findOrFail($id);
        $user = $jurnal->user;
        return view('layouts.admin.detail-jurnal-admin', compact('jurnal', 'user'));
    }

    // Show the comment form for a specific journal
    public function komentarForm($id)
    {
        $jurnal = Jurnal::with('komentar')->findOrFail($id);
        return view('layouts.admin.add-komentar', compact('jurnal'));
    }

    // Store a new comment
    public function storeKomentar(Request $request, $id)
    {
        $jurnal = Jurnal::findOrFail($id);

        // Check if there's already a comment on this journal, if so, deny adding another one
        if ($jurnal->komentar()->count() > 0) {
            return redirect()->route('admin.list-jurnal', $jurnal->user_id)
                             ->with('error', 'Komentar sudah ada untuk jurnal ini.');
        }

        // Create a new comment
        $jurnal->komentar()->create([
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('admin.list-jurnal', $jurnal->user_id);
    }

    // Edit a comment
    public function editKomentar($id)
    {
        $komentar = \App\Models\Komentar::findOrFail($id);
        return view('layouts.admin.edit-komentar', compact('komentar'));
    }

    // Update the comment
    public function updateKomentar(Request $request, $id)
    {
        $komentar = \App\Models\Komentar::findOrFail($id);
        $komentar->update([
            'komentar' => $request->komentar,
        ]);
        return redirect()->route('admin.list-jurnal', $komentar->jurnal->user_id);
    }

    // Delete a comment
    public function deleteKomentar($id)
    {
        $komentar = \App\Models\Komentar::findOrFail($id);
        $komentar->delete();
        return redirect()->route('admin.list-jurnal', $komentar->jurnal->user_id);
    }
}
