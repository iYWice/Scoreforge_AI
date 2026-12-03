<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiInsight extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'generated_by',
        'type',
        'performance_summary',
        'key_findings',
        'recommended_actions',
        'analytics_snapshot',
        'analytics_hash',
        'results_updated_at',
        'model',
        'generated_at',
    ];

    protected $casts = [
        'key_findings' => 'array',
        'recommended_actions' => 'array',
        'analytics_snapshot' => 'array',
        'results_updated_at' => 'datetime',
        'generated_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function generator()
    {
        return $this->belongsTo(
            User::class,
            'generated_by'
        );
    }
}
