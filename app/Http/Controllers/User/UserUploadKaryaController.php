<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karya;
use Illuminate\Support\Facades\Storage;

class UserUploadKaryaController extends Controller
{
    public function index()
    {
        $karyas = Karya::where('user_id', auth()->id())->get();
        return view('layouts.user.user-upload-karya-magang', compact('karyas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,zip,rar|max:10240'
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

        return redirect()->route('user-upload-karya-magang')->with('success', 'Karya berhasil diupload');
    }

    public function destroy(Karya $karya)
    {
        if ($karya->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        Storage::disk('public')->delete($karya->file_path);
        $karya->delete();

        return redirect()->route('user-upload-karya-magang')->with('success', 'Karya berhasil dihapus');
    }
}
