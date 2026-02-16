<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'order',
        'question_text',
        'options',
        'scores',
        'is_active'
    ];

    protected $casts = [
        'options' => 'array',
        'scores' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Scope untuk mendapatkan soal aktif yang diurutkan
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    /**
     * Get score untuk option tertentu
     */
    public function getScoreForOption($optionIndex)
    {
        return $this->scores[$optionIndex] ?? 0;
    }
}
