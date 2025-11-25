<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    public function edit($id)
    {
        $file = Upload::findOrFail($id);
        return view('edit', compact('file'));
    }

    public function update(Request $request, $id)
    {
        $fileData = Upload::findOrFail($id);

        $request->validate([
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('file')) {
            Storage::delete('public/' . $fileData->filepath);
            $path = $request->file('file')->store('uploads', 'public');
            $filename = $request->file('file')->getClientOriginalName();
        } else {
            $path = $fileData->filepath;
            $filename = $fileData->filename;
        }

        $fileData->update([
            'filename' => $filename,
            'filepath' => $path,
        ]);

        return redirect()->route('dashboard')->with('success', 'File berhasil diperbarui!');
    }

    public function destroy(Upload $upload)
    {
        if ($upload->user_id != auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}