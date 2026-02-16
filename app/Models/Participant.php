<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'total_score',
        'level_result',
        'nama_lengkap',
        'no_whatsapp',
        'email',
        'pendidikan_terakhir',
        'minat_karier',
        'barcode_location',
        'form_completed'
    ];

    protected $casts = [
        'form_completed' => 'boolean'
    ];

    /**
     * Relasi ke answers
     */
    public function answers()
    {
        return $this->hasMany(Answer::class, 'session_id', 'session_id');
    }

    /**
     * Determine level based on total score
     */
    public function determineLevelResult()
    {
        $score = $this->total_score;
        
        if ($score >= 36) {
            return 'Sangat Siap - Kamu memiliki pemahaman yang baik tentang K3';
        } elseif ($score >= 28) {
            return 'Siap Memulai Pembelajaran K3';
        } elseif ($score >= 20) {
            return 'Perlu Penguatan Dasar';
        } else {
            return 'Tahap Pengenalan Awal';
        }
    }
}