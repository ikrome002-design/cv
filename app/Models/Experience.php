<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'role',
        'company',
        'location',
        'start_label',
        'end_label',
        'start_date',
        'end_date',
        'is_current',
        'bullets',
        'display_order',
    ];

    protected $casts = [
        'bullets' => 'array',
        'is_current' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function getPeriodAttribute(): string
    {
        $end = $this->is_current ? 'Present' : ($this->end_label ?? 'Present');

        return trim("{$this->start_label} – {$end}");
    }
}
