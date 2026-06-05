<?php

namespace Database\Seeders;

use App\Models\CvAsset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CvAssetSeeder extends Seeder
{
    public function run(): void
    {
        $relativePath = 'private/cv/paul-nderitu-cv-2026.pdf';
        $disk = 'local';

        if (! Storage::disk($disk)->exists($relativePath)) {
            $this->command?->warn(
                "Skipping CV asset seed: file not found at storage/app/{$relativePath}",
            );

            return;
        }

        CvAsset::query()->update(['is_current' => false]);

        CvAsset::query()->updateOrCreate(
            ['version_label' => '2026.05'],
            [
                'file_path' => $relativePath,
                'disk' => $disk,
                'original_filename' => 'Paul_Nderitu_C.V._2026.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => Storage::disk($disk)->size($relativePath),
                'is_current' => true,
            ],
        );
    }
}
