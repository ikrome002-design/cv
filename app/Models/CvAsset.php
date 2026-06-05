<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CvAsset extends Model
{
    protected $fillable = [
        'version_label',
        'file_path',
        'disk',
        'original_filename',
        'mime_type',
        'file_size',
        'is_current',
        'download_count',
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'file_size' => 'integer',
        'download_count' => 'integer',
    ];

    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    public function incrementDownloadCount(): void
    {
        $this->newQuery()
            ->whereKey($this->getKey())
            ->update(['download_count' => DB::raw('download_count + 1')]);
    }
}
