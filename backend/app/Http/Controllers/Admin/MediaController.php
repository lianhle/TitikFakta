<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('uploader')->latest();

        if ($request->filled('type')) {
            $query->where('mime_type', 'like', $request->type . '%');
        }
        if ($request->filled('search')) {
            $query->where('original_name', 'like', '%' . $request->search . '%');
        }

        $media = $query->paginate(24)->withQueryString();
        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file'    => 'required|file|mimes:jpg,jpeg,png,gif,webp,svg,pdf|max:10240',
            'alt_text'=> 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
        ]);

        $file     = $request->file('file');
        $folder   = 'media/' . now()->format('Y/m');
        $path     = $file->store($folder, 'public');
        $filename = pathinfo($path, PATHINFO_FILENAME);

        $media = Media::create([
            'uploader_id'   => Auth::id(),
            'file_path'     => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type'     => $file->getMimeType(),
            'size'          => $file->getSize(),
            'alt_text'      => $request->alt_text ?? $filename,
            'caption'       => $request->caption,
            'disk'          => 'public',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'id'       => $media->id,
                'url'      => Storage::disk('public')->url($path),
                'filename' => $file->getClientOriginalName(),
            ]);
        }

        return back()->with('success', 'File berhasil diupload.');
    }

    public function destroy(Media $medium)
    {
        Storage::disk('public')->delete($medium->file_path);
        $medium->delete();

        return back()->with('success', 'File berhasil dihapus.');
    }
}
