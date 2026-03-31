<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'formation_id',
        'participant_id',
        'training_session_id',
        'enrolled_at',
        'status',
        'progress_percent',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
            'progress_percent' => 'integer',
        ];
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function participant()
    {
        return $this->belongsTo(User::class, 'participant_id');
    }

    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }
}
