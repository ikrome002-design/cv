<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationEntry extends Model
{
    protected $table = 'education_entries';

    protected $fillable = [
        'title',
        'institution',
        'year',
        'description',
        'display_order',
    ];
}
