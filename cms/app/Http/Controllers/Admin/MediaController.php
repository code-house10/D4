<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    protected MediaService $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    /**
     * Display a listing of media files.
     */
    public function index(Request $request)
    {
        $query = Media::query();

        // Filter by type
        if ($request->has('type')) {
            $type = $request->input('type');
            if ($type === 'images') {
                $query->where('mime_type', 'like', 'image/%');
            } elseif ($type === 'documents') {
                $query->where('mime_type', 'not like', 'image/%');
            }
        }

        // Search by filename or alt text
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('filename', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        $media = $query->latest()->paginate(24);

        return view('admin.media.index', [
            'media' => $media,
            'view' => $request->input('view', 'grid'),
        ]);
    }

    /**
     * Show the form for uploading new media.
     */
    public function create()
    {
        return view('admin.media.create');
    }

    /**
     * Store newly uploaded media files.
     */
    public function store(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx',
            'alt_text' => 'nullable|string|max:255',
        ]);

        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $media = $this->mediaService->upload($file, $request->input('alt_text'));
            $uploaded[] = $media;
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم رفع الملفات بنجاح',
                'media' => $uploaded,
            ]);
        }

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'تم رفع ' . count($uploaded) . ' ملف بنجاح');
    }

    /**
     * Display the specified media file.
     */
    public function show(Media $medium)
    {
        return view('admin.media.show', ['media' => $medium]);
    }

    /**
     * Update the specified media (alt text only).
     */
    public function update(Request $request, Media $medium)
    {
        $validated = $request->validate([
            'alt_text' => 'nullable|string|max:255',
        ]);

        $medium->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الملف بنجاح',
            ]);
        }

        return redirect()
            ->route('admin.media.show', $medium)
            ->with('success', 'تم تحديث الملف بنجاح');
    }

    /**
     * Remove the specified media file.
     */
    public function destroy(Media $medium)
    {
        $this->mediaService->deleteFiles($medium);
        $medium->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم حذف الملف بنجاح',
            ]);
        }

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'تم حذف الملف بنجاح');
    }
}
