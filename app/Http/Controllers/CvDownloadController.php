<?php

namespace App\Http\Controllers;

use App\Models\CvAsset;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvDownloadController extends Controller
{
    public function __invoke(): StreamedResponse
    {
        $asset = CvAsset::query()->current()->firstOrFail();

        abort_unless(
            Storage::disk($asset->disk)->exists($asset->file_path),
            404,
            'CV file is missing on disk.',
        );

        $asset->incrementDownloadCount();

        return Storage::disk($asset->disk)->download(
            $asset->file_path,
            $asset->original_filename,
            [
                'Content-Type' => $asset->mime_type,
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ],
        );
    }
}
