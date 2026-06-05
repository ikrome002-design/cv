<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_assets', function (Blueprint $table) {
            $table->id();
            $table->string('version_label');
            $table->string('file_path');
            $table->string('disk')->default('local');
            $table->string('original_filename');
            $table->string('mime_type')->default('application/pdf');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->boolean('is_current')->default(false);
            $table->unsignedBigInteger('download_count')->default(0);
            $table->timestamps();

            $table->index(['is_current']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_assets');
    }
};
