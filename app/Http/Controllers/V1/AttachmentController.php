<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentController extends BaseController
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:2048', // Max file size of 2MB
            'type' => 'required|string|in:profiles,certificates,other',
        ]);

        $file = $validated['file'];
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = "{$validated['type']}" . "/{$filename}";

        Storage::disk('supabase')->putFileAs(
            dirname($path),
            $file,
            basename($path),
            ['visibility' => 'public']
        );

        if ($path) {
            $mimeType = $request->file('file')->getMimeType();
            $attachment = Attachment::create([
                'mime_type' => $mimeType,
                'url' => $path,
            ]);
            return $this->success($attachment, 'File uploaded successfully.');
        } else {
            return $this->error([], 'File upload failed.', 500);
        }
    }
}
