<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            return view('layouts.reviewer.v-data-jurnal-kegiatan', [
                'user' => $user,
                'message' => 'User belum memiliki perencanaan.'
            ]);
        }

        $startDate = Carbon::parse($perencanaan->tanggal_mulai);
        $endDate = Carbon::parse($perencanaan->tanggal_akhir);

        // Hitung total pekan
        $totalWeeks = ceil($startDate->diffInDays($endDate) / 7);

        // Kelompokkan dalam blok 4 pekan
        $jurnalBlocks = [];
        $currentBlock = 1;

        for ($week = 1; $week <= $totalWeeks; $week += 4) {
            $weeksInBlock = min(4, $totalWeeks - $week + 1);

            $blockStartDate = $startDate->copy()->addWeeks($week - 1);
            $blockEndDate = $blockStartDate->copy()->addWeeks($weeksInBlock - 1)->endOfDay();

            if ($blockEndDate->gt($endDate)) {
                $blockEndDate = $endDate;
            }

            $jurnals = Jurnal::where('user_id', $user->id)
                ->whereBetween('pekan_ke', [$week, $week + $weeksInBlock - 1])
                ->orderBy('pekan_ke')
                ->get()
                ->keyBy('pekan_ke');

            // Cek apakah semua jurnal dalam blok ini sudah disetujui
            $isCompleted = true;
            $hasAnyJournal = false;

            for ($i = $week; $i < $week + $weeksInBlock; $i++) {
                if (isset($jurnals[$i])) {
                    $hasAnyJournal = true;
                    if ($jurnals[$i]->status !== Jurnal::STATUS_APPROVED) {
                        $isCompleted = false;
                        break;
                    }
                } else {
                    $isCompleted = false;
                    break;
                }
            }

            // Jika tidak ada jurnal sama sekali, tidak dianggap completed
            if (!$hasAnyJournal) {
                $isCompleted = false;
            }

            $jurnalBlocks[] = [
                'block_number' => $currentBlock,
                'pekan_mulai' => $week,
                'pekan_akhir' => $week + $weeksInBlock - 1,
                'total_pekan' => $weeksInBlock,
                'tanggal_mulai' => $blockStartDate,
                'tanggal_akhir' => $blockEndDate,
                'jurnals' => $jurnals,
                'is_completed' => $isCompleted
            ];

            $currentBlock++;
        }

        return view('layouts.reviewer.v-data-jurnal-kegiatan', [
            'user' => $user,
            'jurnalBlocks' => $jurnalBlocks
        ]);
    }

    public function showDetail($id)
    {
        $user = User::findOrFail($id);
        $perencanaan = $user->perencanaan;

        if (!$perencanaan) {
            abort(404, 'Perencanaan tidak ditemukan');
        }

        $startDate = Carbon::parse($perencanaan->tanggal_mulai);

        // Handle both cases (with journal ID or block parameter)
        if (request()->has('block')) {
            $blockNumber = request()->input('block');
            $pekanStart = (($blockNumber - 1) * 4) + 1;
            $pekanEnd = min($pekanStart + 3, ceil($startDate->diffInDays(Carbon::parse($perencanaan->tanggal_akhir)) / 7));
            $emptyBlock = true; // Default assumption
        } else {
            $jurnal = Jurnal::with('user')->findOrFail($id);
            $pekanKe = $jurnal->pekan_ke;
            $blockNumber = ceil($pekanKe / 4);
            $pekanStart = (($blockNumber - 1) * 4) + 1;
            $pekanEnd = min($pekanStart + 3, ceil($startDate->diffInDays(Carbon::parse($perencanaan->tanggal_akhir)) / 7));
            $emptyBlock = false;
        }

        // Calculate block dates
        $blockStartDate = $startDate->copy()->addWeeks($pekanStart - 1);
        $blockEndDate = $startDate->copy()->addWeeks($pekanEnd)->endOfDay();

        // Prepare data for all weeks in the block
        $jurnalsByWeek = [];
        $hasAnyJournal = false; // Flag to check if any journal exists in this block

        for ($week = $pekanStart; $week <= $pekanEnd; $week++) {
            $weekJurnal = Jurnal::where('user_id', $user->id)
                ->where('pekan_ke', $week)
                ->first();

            $weekStartDate = $startDate->copy()->addWeeks($week - 1);
            $weekEndDate = $weekStartDate->copy()->addDays(6)->endOfDay();

            if ($weekJurnal) {
                $hasAnyJournal = true;
            }

            $jurnalsByWeek[$week] = [
                'exists' => (bool)$weekJurnal,
                'data' => $weekJurnal,
                'tanggal_mulai' => $weekStartDate,
                'tanggal_akhir' => $weekEndDate
            ];
        }

        // Update emptyBlock status based on actual data
        if ($hasAnyJournal) {
            $emptyBlock = false;
        }

        return view('layouts.reviewer.v-detail-jurnal-kegiatan', [
            'jurnal' => $jurnal ?? null,
            'user' => $user,
            'blockNumber' => $blockNumber,
            'pekanStart' => $pekanStart,
            'pekanEnd' => $pekanEnd,
            'blockStartDate' => $blockStartDate,
            'blockEndDate' => $blockEndDate,
            'jurnalsByWeek' => $jurnalsByWeek,
            'emptyBlock' => $emptyBlock
        ]);
    }

    public function approveJournal(Request $request, $journalId)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'comment' => 'required_if:action,reject|string|max:500'
        ]);

        $jurnal = Jurnal::findOrFail($journalId);

        if ($request->action === 'approve') {
            $jurnal->status = 'approved';
            $jurnal->reviewer_comment = null;
            $message = 'Jurnal telah disetujui';
        } else {
            $jurnal->status = 'rejected';
            $jurnal->reviewer_comment = $request->comment;
            $message = 'Jurnal telah ditolak';
        }

        $jurnal->save();

        return redirect()->back()
            ->with('success', $message)
            ->withInput();
    }


    public function approveJournalBlock(Request $request, $blockNumber)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|array',
            'status.*' => 'in:approve,reject',
            'comments' => 'nullable|array',
            'comments.*' => 'nullable|string|max:500'
        ]);

        $user = User::findOrFail($request->user_id);
        $perencanaan = $user->perencanaan;

        if (!$perencanaan) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Perencanaan tidak ditemukan'
                ], 404);
            }
            return back()->with('error', 'Perencanaan tidak ditemukan');
        }

        $pekanStart = (($blockNumber - 1) * 4) + 1;
        $pekanEnd = min($pekanStart + 3, ceil(Carbon::parse($perencanaan->tanggal_mulai)
            ->diffInDays(Carbon::parse($perencanaan->tanggal_akhir)) / 7));

        DB::beginTransaction();
        try {
            for ($week = $pekanStart; $week <= $pekanEnd; $week++) {
                $jurnal = Jurnal::where('user_id', $user->id)
                    ->where('pekan_ke', $week)
                    ->first();

                if ($jurnal && isset($request->status[$week])) {
                    // Update status berdasarkan aksi reviewer
                    $jurnal->status = $request->status[$week] === 'approve' ?
                        Jurnal::STATUS_APPROVED :
                        Jurnal::STATUS_REJECTED;

                    // Update komentar jika ditolak
                    if ($request->status[$week] === 'reject') {
                        if (!isset($request->comments[$week]) || empty($request->comments[$week])) {
                            throw new \Exception('Komentar wajib diisi untuk jurnal yang ditolak');
                        }
                        $jurnal->reviewer_comment = $request->comments[$week];
                    } else {
                        $jurnal->reviewer_comment = null;
                    }

                    $jurnal->save();
                }
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status jurnal berhasil diperbarui'
                ]);
            }

            return back()->with('success', 'Status jurnal berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui status jurnal: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal memperbarui status jurnal: ' . $e->getMessage());
        }
    }
}
