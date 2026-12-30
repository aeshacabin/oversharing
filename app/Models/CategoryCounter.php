<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryCounter extends Model
{
    public const PREFIXES = [
        'mahasiswa' => 'M',
        'dosen' => 'D',
        'staf' => 'S',
    ];

    protected $table = 'category_counters';

    protected $fillable = [
        'category',
        'prefix',
        'last_number',
    ];

    protected $casts = [
        'last_number' => 'integer',
    ];
}
