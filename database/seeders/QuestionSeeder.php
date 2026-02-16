<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            [
                'order' => 1,
                'question_text' => 'Saya memahami bahwa K3 bertujuan melindungi keselamatan dan kesehatan pekerja',
                'options' => ['Sangat setuju', 'Setuju', 'Masih belajar', 'Baru mengetahui'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 2,
                'question_text' => 'Saya menyadari bahwa penerapan K3 penting di semua jenis tempat kerja',
                'options' => ['Sangat setuju', 'Setuju', 'Baru menyadari', 'Belum terlalu paham'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 3,
                'question_text' => 'Saya tertarik mempelajari K3 sebagai bekal memasuki dunia kerja',
                'options' => ['Sangat tertarik', 'Tertarik', 'Masih eksplorasi', 'Belum yakin'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 4,
                'question_text' => 'Saya bersedia mempelajari dasar-dasar K3 meskipun belum memiliki pengalaman kerja',
                'options' => ['Ya Sangat Bersedia', 'Bersedia', 'Masih Ragu', 'Belum Siap'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 5,
                'question_text' => 'Saya memahami bahwa bekerja aman adalah tanggung jawab setiap pekerja',
                'options' => ['Sangat Setuju', 'Setuju', 'Mulai Memahami', 'Baru Mengetahui'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 6,
                'question_text' => 'Jika diberikan materi yang jelas dan bertahap, saya yakin bisa memahami K3',
                'options' => ['Sangat Yakin', 'Yakin', 'Cukup Yakin', 'Masih Ragu'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 7,
                'question_text' => 'Saya tertarik memiliki pemahaman K3 sebagai nilai tambah saat melamar pekerjaan',
                'options' => ['Sangat Setuju', 'Setuju', 'Masih Mempertimbangkan', 'Baru Terpikirkan'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 8,
                'question_text' => 'Saya siap mempelajari istilah-istilah dasar K3 yang sering digunakan di dunia kerja',
                'options' => ['Siap', 'Cukup Siap', 'Masih Ragu', 'Belum'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 9,
                'question_text' => 'Saya terbuka untuk belajar hal baru meskipun di luar jurusan atau latar belakang saya',
                'options' => ['Sangat Terbuka', 'Terbuka', 'Cukup Terbuka', 'Masih Ragu'],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ],
            [
                'order' => 10,
                'question_text' => ' Saya ingin memahami K3 sebagai bagian dari persiapan karier profesional saya',
                'options' => ['Sangat Setuju', 'Setuju', 'Masih Ekspetasi', 'Belum Yakin' ],
                'scores' => [4, 3, 2, 1],
                'is_active' => true
            ]
        ];

        foreach ($questions as $question) {
            Question::create($question);
        }
    }
}