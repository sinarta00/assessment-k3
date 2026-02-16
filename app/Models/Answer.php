<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'question_id',
        'selected_option',
        'score'
    ];

    /**
     * Relasi ke question
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Relasi ke participant
     */
    public function participant()
    {
        return $this->belongsTo(Participant::class, 'session_id', 'session_id');
    }
}