<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'title',
        'tagline',
        'summary',
        'email',
        'phone',
        'location',
        'socials',
        'avatar_path',
        'og_image_path',
    ];

    protected $casts = [
        'socials' => 'array',
    ];

    public static function current(): self
    {
        return self::query()->orderBy('id')->firstOrFail();
    }
}
