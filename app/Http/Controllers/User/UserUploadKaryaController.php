<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karya;
use App\Models\Perencanaan;
use Illuminate\Support\Facades\Storage;

class UserUploadKaryaController extends Controller
{
    public function index()
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        if (!$perencanaan) {
            return view('layouts.user.user-upload-karya-magang', [
                'message' => 'Lengkapi perencanaan terlebih dahulu untuk mengakses menu ini.',
                'karyas' => collect() // Empty collection
            ]);
        }

        $karyas = Karya::where('user_id', auth()->id())->get();
        return view('layouts.user.user-upload-karya-magang', compact('karyas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,zip,rar,jpg,jpeg|max:15360'
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('karya', $fileName, 'public');

        Karya::create([
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize()
        ]);

        return redirect()->route('user-upload-karya-magang')->with('success', 'File Berhasil diupload');
    }

    public function destroy($id)
    {
        $karya = Karya::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $karya->delete();

        return response()->json([
            'success' => true,
            'message' => 'File berhasil dihapus'
        ]);
    }
}
