<?php

namespace App\Models;

use Database\Factories\InterviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    /** @use HasFactory<InterviewFactory> */
    use HasFactory;

    /**
     * Batas jadwal per lamaran (BR-J2).
     */
    public const MAX_PER_APPLICATION = 3;

    protected $fillable = [
        'scheduled_at',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime:Y-m-d H:i',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}