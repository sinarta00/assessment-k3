@extends('layout')

@section('title', 'Hasil Assessment K3')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg card-shadow p-6 md:p-10 mb-8">
        <!-- Congratulations Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-[#ffe6eb] rounded-full mb-4">
                <svg class="w-10 h-10 text-[#800020]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-[#4b0014] mb-2">
                Selamat! Assessment Selesai
            </h2>
            <p class="text-[#4b0014]">
                Berikut adalah hasil self-assessment Anda
            </p>
        </div>

        <!-- Score Display -->
        <div class="bg-gradient-to-r from-[#800020] to-[#4b0014] rounded-xl p-6 mb-8 text-white text-center">
            <p class="text-sm uppercase tracking-wide mb-2 opacity-90">Total Skor Anda</p>
            <p class="text-5xl font-bold mb-2">{{ $participant->total_score }}</p>
            <p class="text-sm opacity-90">dari 40 poin maksimal</p>
        </div>

        <!-- Level Result -->
        <div class="bg-red-50 rounded-xl p-6 mb-8">
            <h3 class="text-xl font-bold text-[#4b0014] mb-3">
                Level Kesiapan: {{ $participant->level_result }}
            </h3>
            <div class="text-[#4b0014] leading-relaxed">
                @if($participant->total_score >= 36)
                    <p class="mb-3">
                        Luar biasa! Kamu memiliki pemahaman yang sangat baik tentang K3 dan siap untuk mendalami materi yang lebih advanced. 
                    </p>
                    <p>
                        Kamu bisa langsung fokus pada sertifikasi profesional dan implementasi K3 di industri.
                    </p>
                @elseif($participant->total_score >= 28)
                    <p class="mb-3">
                        Berdasarkan hasil self-assessment, kamu berada pada Level <strong>Siap Memulai Pembelajaran K3</strong>. 
                        Ini menunjukkan bahwa kamu memiliki minat dan kesiapan awal untuk mempelajari dasar-dasar K3 secara bertahap dan terarah.
                    </p>
                    <p>
                        Dengan motivasi yang baik, kamu bisa mulai mempelajari konsep-konsep fundamental K3 dan mengembangkan kompetensi di bidang ini.
                    </p>
                @elseif($participant->total_score >= 20)
                    <p class="mb-3">
                        Kamu sudah memiliki dasar pemahaman tentang K3, namun perlu penguatan pada beberapa aspek fundamental.
                    </p>
                    <p>
                        Kami merekomendasikan untuk memulai dengan materi dasar K3 dan secara bertahap meningkatkan pemahaman melalui pelatihan dan praktek.
                    </p>
                @else
                    <p class="mb-3">
                        Ini adalah tahap pengenalan awal dengan K3. Tidak perlu khawatir, semua orang memulai dari sini!
                    </p>
                    <p>
                        Kami akan membantu kamu memahami pentingnya K3 dari dasar dan membangun fondasi yang kuat untuk pengembangan selanjutnya.
                    </p>
                @endif
            </div>
        </div>

        <!-- Next Steps -->
        <div class="border-t border-gray-200 pt-6">
            <h4 class="font-bold text-[#4b0014] mb-4 text-lg">
                🎁 Dapatkan Bonus Gratis!
            </h4>
            <ul class="space-y-3 mb-6">
                <li class="flex items-start">
                    <svg class="w-6 h-6 text-[#800020] mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-[#4b0014]"><strong>E-Book K3</strong> - Panduan lengkap untuk pemula</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-6 h-6 text-[#800020] mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-[#4b0014]"><strong>Template CV ATS</strong> - Resume yang ATS-friendly untuk melamar kerja</span>
                </li>
            </ul>

            <div class="text-center">
                <a 
                    href="{{ route('assessment.form') }}" 
                    class="inline-block bg-gradient-to-r from-[#800020] to-[#4b0014] text-white font-bold py-4 px-8 rounded-lg 
                           hover:from-[#990033] hover:to-[#5a001a] transform hover:scale-105 transition-all duration-200 shadow-lg"
                >
                    Klaim Bonus Sekarang →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
