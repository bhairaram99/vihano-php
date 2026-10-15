<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MediaFile;
use App\Models\PageSection;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = MediaFile::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('original_name', 'like', "%{$search}%")
                  ->orWhere('alt_text', 'like', "%{$search}%")
                  ->orWhere('caption', 'like', "%{$search}%");
            });
        }

        if ($type = $request->input('type')) {
            if ($type === 'image') {
                $query->where('mime_type', 'like', 'image/%');
            } elseif ($type === 'document') {
                $query->where('mime_type', 'like', 'application/%');
            }
        }

        $files = $query->latest()->paginate(24)->withQueryString();

        return view('admin.media.index', compact('files'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg,pdf,doc,docx|max:10240', // 10MB max
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
        ]);

        $uploaded = $request->file('file');
        $ext = strtolower($uploaded->getClientOriginalExtension());

        // Dangerous executable extensions block
        $forbiddenExts = ['php', 'phtml', 'phar', 'exe', 'sh', 'bat', 'cmd', 'js', 'html', 'htm', 'cgi', 'pl'];
        if (in_array($ext, $forbiddenExts, true)) {
            return back()->with('error', 'Execution risk: This file extension is strictly prohibited.');
        }

        // SVG sanitization check
        if ($ext === 'svg') {
            $content = file_get_contents($uploaded->getRealPath());
            if (preg_match('/<script|javascript:|onload|onerror/i', $content)) {
                return back()->with('error', 'SVG rejected: Malicious script tags detected in vector content.');
            }
        }

        $safeName = Str::uuid() . '.' . $ext;
        $path = $uploaded->storeAs('media', $safeName, 'public');

        $dimensions = null;
        if (str_starts_with($uploaded->getMimeType(), 'image/')) {
            $info = @getimagesize($uploaded->getRealPath());
            if ($info) {
                $dimensions = ['width' => $info[0], 'height' => $info[1]];
            }
        }

        $media = MediaFile::create([
            'user_id' => Auth::id(),
            'original_name' => $uploaded->getClientOriginalName(),
            'file_name' => $safeName,
            'file_path' => 'storage/' . $path,
            'disk' => 'public',
            'mime_type' => $uploaded->getMimeType(),
            'file_size' => $uploaded->getSize(),
            'width' => $dimensions['width'] ?? null,
            'height' => $dimensions['height'] ?? null,
            'alt_text' => $request->input('alt_text') ?: pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME),
            'caption' => $request->input('caption'),
        ]);

        AuditLog::record('media_uploaded', "Uploaded media file: {$media->original_name} ({$media->formatted_size})", $media);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'media' => $media,
                'url' => $media->url,
            ]);
        }

        return back()->with('success', 'Media file uploaded successfully.');
    }

    public function update(Request $request, MediaFile $media)
    {
        $validated = $request->validate([
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
        ]);

        $media->update($validated);

        AuditLog::record('media_updated', "Updated alt text and caption for {$media->original_name}", $media);

        return back()->with('success', 'Media details updated.');
    }

    public function destroy(Request $request, MediaFile $media)
    {
        $force = $request->boolean('force');
        $filePath = $media->file_path;

        // Check where this file is currently used
        $usedInSections = PageSection::where('data', 'like', "%{$filePath}%")->count();
        $usedInSettings = SiteSetting::where('value', 'like', "%{$filePath}%")->count();

        if (($usedInSections > 0 || $usedInSettings > 0) && !$force) {
            $count = $usedInSections + $usedInSettings;
            return back()->with('warning_used', [
                'id' => $media->id,
                'message' => "Warning: This file appears to be used in {$count} published page sections or site settings. Deleting it may cause broken images on the website. Click below if you are certain you want to proceed.",
            ]);
        }

        // Delete from disk if stored in storage
        if (str_starts_with($filePath, 'storage/')) {
            $relPath = str_replace('storage/', '', $filePath);
            Storage::disk($media->disk)->delete($relPath);
        }

        $name = $media->original_name;
        $media->delete();

        AuditLog::record('media_deleted', "Deleted media file: {$name}");

        return back()->with('success', "Media file '{$name}' deleted successfully.");
    }
}
