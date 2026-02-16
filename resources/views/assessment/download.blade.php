@extends('layout')

@section('title', 'Download Bonus')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg card-shadow p-6 md:p-10 mb-8">
        <!-- Success Message -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-[#ffe6eb] rounded-full mb-4">
                <svg class="w-10 h-10 text-[#800020]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-[#4b0014] mb-2">
                Terima Kasih, {{ $participant->nama_lengkap }}!
            </h2>
            <p class="text-[#4b0014] text-lg">
                Bonus gratis Anda sudah siap untuk diunduh
            </p>
        </div>

        <!-- Download Cards -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <!-- E-Book Card -->
            <div class="border-2 border-[#800020] rounded-xl p-6 hover:border-[#990033] transition-all duration-200 hover:shadow-lg">
                <div class="text-center mb-4">
                    <div class="text-5xl mb-3">📚</div>
                    <h3 class="text-xl font-bold text-[#4b0014] mb-2">
                        E-Book K3
                    </h3>
                    <p class="text-sm text-[#4b0014] mb-4">
                        Panduan lengkap Keselamatan dan Kesehatan Kerja untuk pemula
                    </p>
                </div>
                <a 
                    href="{{ route('download.ebook') }}" 
                    class="block w-full bg-gradient-to-r from-[#800020] to-[#4b0014] text-white text-center font-bold py-3 px-4 rounded-lg hover:from-[#990033] hover:to-[#5a001a] transition-all duration-200"
                >
                    Download E-Book
                </a>
            </div>

            <!-- CV ATS Template Card -->
            <div class="border-2 border-[#800020] rounded-xl p-6 hover:border-[#990033] transition-all duration-200 hover:shadow-lg">
                <div class="text-center mb-4">
                    <div class="text-5xl mb-3">📄</div>
                    <h3 class="text-xl font-bold text-[#4b0014] mb-2">
                        Template CV ATS
                    </h3>
                    <p class="text-sm text-[#4b0014] mb-4">
                        Resume profesional yang ATS-friendly untuk melamar kerja
                    </p>
                </div>
                <a 
                    href="{{ route('download.cv') }}" 
                    class="block w-full bg-gradient-to-r from-[#800020] to-[#4b0014] text-white text-center font-bold py-3 px-4 rounded-lg hover:from-[#990033] hover:to-[#5a001a] transition-all duration-200"
                >
                    Download Template CV
                </a>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="bg-[#ffe6eb] border-l-4 border-[#800020] p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-[#800020]" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-[#4b0014]">
                        <strong>Penting:</strong> Link download juga telah dikirimkan ke email Anda di <strong>{{ $participant->email }}</strong>. 
                        Silakan cek inbox atau folder spam.
                    </p>
                </div>
            </div>
        </div>

        <!-- Summary Section -->
        <div class="border-t border-[#800020] pt-6">
            <h4 class="font-bold text-[#4b0014] mb-4 text-lg">
                📊 Ringkasan Assessment Anda
            </h4>
            
            <div class="grid md:grid-cols-2 gap-4 mb-6">
                <div class="bg-[#ffe6eb] rounded-lg p-4">
                    <p class="text-sm text-[#4b0014] mb-1">Total Skor</p>
                    <p class="text-2xl font-bold text-[#800020]">{{ $participant->total_score }}/40</p>
                </div>
                <div class="bg-[#ffe6eb] rounded-lg p-4">
                    <p class="text-sm text-[#4b0014] mb-1">Level Kesiapan</p>
                    <p class="text-lg font-bold text-[#800020]">{{ $participant->level_result }}</p>
                </div>
            </div>

            <div class="bg-[#ffe6eb] rounded-lg p-4">
                <h5 class="font-semibold text-[#4b0014] mb-2">Langkah Selanjutnya:</h5>
                <ul class="space-y-2 text-sm text-[#4b0014]">
                    <li class="flex items-start">
                        <span class="text-[#800020] mr-2">✓</span>
                        <span>Pelajari e-book yang telah Anda download</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-[#800020] mr-2">✓</span>
                        <span>Siapkan CV menggunakan template ATS yang sudah disediakan</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-[#800020] mr-2">✓</span>
                        <span>Follow Instagram dan sosial media kami untuk update pelatihan K3</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- <!-- Contact Section -->
        <div class="mt-8 text-center border-t border-[#800020] pt-6">
            <h5 class="font-semibold text-[#4b0014] mb-3">Ada Pertanyaan?</h5>
            <p class="text-[#4b0014] mb-4">Hubungi kami melalui WhatsApp</p>
            <a 
                href="https://wa.me/{{ $participant->no_whatsapp }}" 
                target="_blank"
                class="inline-flex items-center bg-[#800020] text-white font-bold py-3 px-6 rounded-lg hover:bg-[#990033] transition-all duration-200"
            >
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Chat via WhatsApp
            </a>
        </div> --}}
    </div>
</div>
@endsection
