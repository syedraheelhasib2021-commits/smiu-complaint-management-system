<?php

namespace App\Http\Controllers;

use App\Models\ComplaintAttachment;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function download(
        ComplaintAttachment $attachment
    ): StreamedResponse {

        $complaint = $attachment
            ->complaint()
            ->firstOrFail();

        Gate::authorize(
            'view',
            $complaint
        );

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($attachment->path),
            404,
            'Attachment file not found.'
        );

        $extension = match ($attachment->mime_type) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
            default => 'bin',
        };

        $downloadName = 'attachment-'
            . $attachment->id
            . '.'
            . $extension;

        return $disk->download(
            $attachment->path,
            $downloadName,
            [
                'Content-Type' =>
                    'application/octet-stream',

                'X-Content-Type-Options' =>
                    'nosniff',

                'Cache-Control' =>
                    'private, no-store',
            ]
        );
    }
}