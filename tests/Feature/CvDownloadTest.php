<?php

namespace Tests\Feature;

use App\Models\CvAsset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CvDownloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_cv_download_streams_file_and_increments_counter(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('private/cv/test-cv.pdf', '%PDF-1.4 fake pdf content');

        $asset = CvAsset::create([
            'version_label' => 'test-1',
            'file_path' => 'private/cv/test-cv.pdf',
            'disk' => 'local',
            'original_filename' => 'Paul_Nderitu_CV.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => Storage::disk('local')->size('private/cv/test-cv.pdf'),
            'is_current' => true,
            'download_count' => 0,
        ]);

        $response = $this->get('/cv');

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString(
            'Paul_Nderitu_CV.pdf',
            (string) $response->headers->get('content-disposition'),
        );

        $this->assertSame(1, $asset->fresh()->download_count);
    }

    public function test_cv_download_returns_404_when_file_missing_on_disk(): void
    {
        Storage::fake('local');

        CvAsset::create([
            'version_label' => 'orphan',
            'file_path' => 'private/cv/missing.pdf',
            'disk' => 'local',
            'original_filename' => 'missing.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 0,
            'is_current' => true,
        ]);

        $this->get('/cv')->assertStatus(Response::HTTP_NOT_FOUND);
    }

    public function test_cv_download_returns_404_when_no_current_asset(): void
    {
        $this->get('/cv')->assertStatus(Response::HTTP_NOT_FOUND);
    }
}
