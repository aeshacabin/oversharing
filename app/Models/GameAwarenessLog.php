<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameAwarenessLog extends Model
{
    protected $table = 'game_awareness_logs';

    protected $fillable = [
        'session_token',
        'category',
        'name',
        'jurusan',
        'program_studi',
        'stage1_score',
        'stage2_score',
        'stage3_score',
        'stage4_score',
        'total_score',
        'average_score',
        'completed_stages',
        'is_aware',
        'awareness_category',
        'awareness_level',
        'stage_details',
        'completed_at',
    ];

    protected $casts = [
        'stage1_score' => 'integer',
        'stage2_score' => 'integer',
        'stage3_score' => 'integer',
        'stage4_score' => 'integer',
        'total_score' => 'integer',
        'average_score' => 'float',
        'completed_stages' => 'integer',
        'is_aware' => 'boolean',
        'stage_details' => 'array',
        'completed_at' => 'datetime',
    ];
}
