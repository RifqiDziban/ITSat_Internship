<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\Perencanaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use Illuminate\Http\Request;

class AdminPenilaianController extends Controller
{
    public function index()
    {
        $perencanaans = Perencanaan::with(['user', 'penilaian'])
            ->whereHas('penilaian', function ($query) {
                $query->where('status', 'pending');
            })
            ->orWhereDoesntHave('penilaian')
            ->paginate(10);

        return view('layouts.admin.admin-daftar-penilaian', compact('perencanaans'));
    }

    public function add($perencanaanId)
    {
        $perencanaan = Perencanaan::with('user')->findOrFail($perencanaanId);
        return view('layouts.admin.admin-add-penilaian', compact('perencanaan'));
    }

    public function store(Request $request, $perencanaanId)
    {
        $request->validate([
            'nilai_kerjasama' => 'required|integer|min:0|max:20',
            'nilai_kreativitas' => 'required|integer|min:0|max:20',
            'nilai_disiplin' => 'required|integer|min:0|max:20',
            'nilai_sikap' => 'required|integer|min:0|max:20',
            'nilai_kualitas' => 'required|integer|min:0|max:20',
            'file_sertifikat' => 'nullable|file|mimes:pdf,docx,jpg,jpeg,png|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $perencanaan = Perencanaan::with('user')->findOrFail($perencanaanId);

            // Hitung total nilai
            $totalNilai = array_sum([
                $request->nilai_kerjasama,
                $request->nilai_kreativitas,
                $request->nilai_disiplin,
                $request->nilai_sikap,
                $request->nilai_kualitas
            ]);

            // Upload sertifikat dengan nama asli
            $sertifikatPath = null;
            if ($request->hasFile('file_sertifikat')) {
                $file = $request->file('file_sertifikat');
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();

                // Buat nama file yang unik dengan menambahkan timestamp
                $fileName = $originalName . '_' . time() . '.' . $extension;

                // Simpan file dengan nama yang ditentukan
                $path = $file->storeAs('sertifikats', $fileName, 'public');
                $sertifikatPath = $path;
            }

            // Generate PDF - Perhatikan parameter yang dikirim
            $pdfPath = $this->generateEvaluationPdf($perencanaan, $request->all(), $totalNilai);

            // Simpan data penilaian
            $penilaian = Penilaian::create([
                'user_id' => $perencanaan->user_id,
                'perencanaan_id' => $perencanaanId,
                'kerjasama' => $request->nilai_kerjasama,
                'kreativitas' => $request->nilai_kreativitas,
                'disiplin' => $request->nilai_disiplin,
                'sikap' => $request->nilai_sikap,
                'kualitas_kerja' => $request->nilai_kualitas,
                'total_nilai' => $totalNilai,
                'sertifikat_path' => $sertifikatPath,
                'pdf_path' => $pdfPath,
                'status' => 'completed',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Penilaian dan sertifikat berhasil diupload',
                'redirect' => route('admin.penilaian.index')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error menyimpan penilaian: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan penilaian: ' . $e->getMessage()
            ], 500);
        }
    }


    private function generateEvaluationPdf($perencanaan, $data, $totalNilai)
    {
        $pdf = new Fpdi();

        // Path template PDF
        $templatePath = storage_path('app/templates/Template_Penilaian.pdf');

        if (!file_exists($templatePath)) {
            throw new \Exception("Template PDF tidak ditemukan");
        }

        // Add a page
        $pdf->AddPage();
        $pdf->setSourceFile($templatePath);
        $tplIdx = $pdf->importPage(1);
        $pdf->useTemplate($tplIdx, 0, 0, 210);

        // Set font yang sesuai dengan template
        $pdf->SetFont('Arial', '', 10);

        // Data Mahasiswa
        $pdf->SetXY(74, 59); // Sesuaikan koordinat
        $pdf->Write(0, $perencanaan->user->name ?? '');

        $pdf->SetXY(74, 65);
        $pdf->Write(0, $perencanaan->jobdesk ?? '');

        $pdf->SetXY(74, 72);
        $pdf->Write(0, ($perencanaan->tanggal_mulai ?? '') . ' - ' . ($perencanaan->tanggal_akhir ?? ''));

        // Isi nilai - sesuaikan koordinat dengan template Anda
        $pdf->SetXY(150, 107); // Posisi untuk Kerjasama
        $pdf->Write(0, $data['nilai_kerjasama'] ?? '');

        $pdf->SetXY(150, 117); // Posisi untuk Kreativitas
        $pdf->Write(0, $data['nilai_kreativitas'] ?? '');

        $pdf->SetXY(150, 127); // Posisi untuk Disiplin
        $pdf->Write(0, $data['nilai_disiplin'] ?? '');

        $pdf->SetXY(150, 137); // Posisi untuk Sikap
        $pdf->Write(0, $data['nilai_sikap'] ?? '');

        $pdf->SetXY(150, 147); // Posisi untuk Kualitas
        $pdf->Write(0, $data['nilai_kualitas'] ?? '');

        $pdf->SetXY(150, 157); // Posisi untuk Total Nilai
        $pdf->Write(0, $totalNilai ?? '');

        $fileName = 'penilaian_' . $perencanaan->user_id . '_' . time() . '.pdf';
        $storagePath = 'public/penilaians/' . $fileName;

        // Buat direktori jika belum ada
        if (!Storage::exists('public/penilaians')) {
            Storage::makeDirectory('public/penilaians');
        }

        // Output PDF ke string
        $pdfContent = $pdf->Output('', 'S');

        // Simpan file
        Storage::put($storagePath, $pdfContent);

        // Verifikasi file tersimpan
        if (!Storage::exists($storagePath)) {
            throw new \Exception("Gagal menyimpan file PDF");
        }

        // Kembalikan path relatif (tanpa 'public/') untuk disimpan di database
        return 'penilaians/' . $fileName;
    }
}
