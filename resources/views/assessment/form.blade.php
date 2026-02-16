@extends('layout')

@section('title', 'Form Akses Bonus')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg card-shadow p-6 md:p-8 mb-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-[#4b0014] mb-3">
                Akses Bonus Gratis
            </h2>
            <p class="text-[#4b0014]">
                Lengkapi data di bawah untuk mendapatkan E-Book K3 dan Template CV ATS
            </p>
        </div>

        <!-- Bonus Preview -->
        <div class="bg-gradient-to-r from-[#ffe6eb] to-[#f9d6dd] rounded-lg p-4 mb-6 border border-[#800020]">
            <div class="flex items-center justify-center space-x-4">
                <div class="text-center">
                    <div class="text-3xl mb-1">📚</div>
                    <p class="text-xs text-[#4b0014] font-medium">E-Book K3</p>
                </div>
                <div class="text-2xl text-[#800020]">+</div>
                <div class="text-center">
                    <div class="text-3xl mb-1">📄</div>
                    <p class="text-xs text-[#4b0014] font-medium">Template CV ATS</p>
                </div>
            </div>
        </div>

        <form action="{{ route('assessment.submitForm') }}" method="POST">
            @csrf

            <!-- Nama Lengkap -->
            <div class="mb-5">
                <label class="block text-[#4b0014] font-semibold mb-2" for="nama_lengkap">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="nama_lengkap"
                    name="nama_lengkap" 
                    value="{{ old('nama_lengkap', $participant->nama_lengkap) }}"
                    class="w-full px-4 py-3 border border-[#800020] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#800020] focus:border-transparent"
                    placeholder="Masukkan nama lengkap Anda"
                    required
                >
                @error('nama_lengkap')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- No. WhatsApp -->
            <div class="mb-5">
                <label class="block text-[#4b0014] font-semibold mb-2" for="no_whatsapp">
                    No. WhatsApp <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="no_whatsapp"
                    name="no_whatsapp" 
                    value="{{ old('no_whatsapp', $participant->no_whatsapp) }}"
                    class="w-full px-4 py-3 border border-[#800020] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#800020] focus:border-transparent"
                    placeholder="Contoh: 08123456789"
                    required
                >
                @error('no_whatsapp')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-5">
                <label class="block text-[#4b0014] font-semibold mb-2" for="email">
                    Email <span class="text-red-500">*</span>
                </label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    value="{{ old('email', $participant->email) }}"
                    class="w-full px-4 py-3 border border-[#800020] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#800020] focus:border-transparent"
                    placeholder="nama@email.com"
                    required
                >
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pendidikan Terakhir -->
            <div class="mb-5">
                <label class="block text-[#4b0014] font-semibold mb-2" for="pendidikan_terakhir">
                    Pendidikan Terakhir <span class="text-red-500">*</span>
                </label>
                <select 
                    id="pendidikan_terakhir"
                    name="pendidikan_terakhir" 
                    class="w-full px-4 py-3 border border-[#800020] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#800020] focus:border-transparent"
                    required
                >
                    <option value="">Pilih pendidikan terakhir</option>
                    <option value="SMA" {{ old('pendidikan_terakhir', $participant->pendidikan_terakhir) == 'SMA' ? 'selected' : '' }}>SMA</option>
                    <option value="SMK" {{ old('pendidikan_terakhir', $participant->pendidikan_terakhir) == 'SMK' ? 'selected' : '' }}>SMK</option>
                    <option value="D3" {{ old('pendidikan_terakhir', $participant->pendidikan_terakhir) == 'D3' ? 'selected' : '' }}>D3</option>
                    <option value="S1" {{ old('pendidikan_terakhir', $participant->pendidikan_terakhir) == 'S1' ? 'selected' : '' }}>S1</option>
                </select>
                @error('pendidikan_terakhir')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Minat Karier -->
            <div class="mb-5">
                <label class="block text-[#4b0014] font-semibold mb-2" for="minat_karier">
                    Minat Karier <span class="text-red-500">*</span>
                </label>
                <select 
                    id="minat_karier"
                    name="minat_karier" 
                    class="w-full px-4 py-3 border border-[#800020] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#800020] focus:border-transparent"
                    required
                >
                    <option value="">Pilih minat karier</option>
                    <option value="K3 Industri" {{ old('minat_karier', $participant->minat_karier) == 'K3 Industri' ? 'selected' : '' }}>K3 Industri</option>
                    <option value="K3 Tambang" {{ old('minat_karier', $participant->minat_karier) == 'K3 Tambang' ? 'selected' : '' }}>K3 Tambang</option>
                    <option value="Lainnya" {{ old('minat_karier', $participant->minat_karier) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    <option value="Masih Eksplorasi" {{ old('minat_karier', $participant->minat_karier) == 'Masih Eksplorasi' ? 'selected' : '' }}>Masih Eksplorasi</option>
                </select>
                @error('minat_karier')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Barcode Location -->
            <div class="mb-6">
                <label class="block text-[#4b0014] font-semibold mb-2" for="barcode_location">
                    Dimana Barcode Diakses? <span class="text-red-500">*</span>
                </label>
                <select 
                    id="barcode_location"
                    name="barcode_location" 
                    class="w-full px-4 py-3 border border-[#800020] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#800020] focus:border-transparent"
                    required
                >
                    <option value="">Pilih lokasi</option>
                    <option value="Pelita Grafia Fotocopy" {{ old('barcode_location', $participant->barcode_location) == 'Pelita Grafia Fotocopy' ? 'selected' : '' }}>Pelita Grafia Fotocopy</option>
                    <option value="Shakum Coffee" {{ old('barcode_location', $participant->barcode_location) == 'Shakum Coffee' ? 'selected' : '' }}>Shakum Coffee</option>
                    <option value="Fotocopy Sarjana" {{ old('barcode_location', $participant->barcode_location) == 'Fotocopy Sarjana' ? 'selected' : '' }}>Fotocopy Sarjana</option>
                </select>
                @error('barcode_location')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button 
                    type="submit" 
                    class="bg-gradient-to-r from-[#800020] to-[#4b0014] text-white font-bold py-4 px-8 rounded-lg 
                           hover:from-[#990033] hover:to-[#5a001a] transform hover:scale-105 transition-all duration-200 shadow-lg w-full md:w-auto"
                >
                    Akses Bonus Sekarang →
                </button>
            </div>
        </form>

        <!-- Privacy Note -->
        <div class="mt-6 text-center">
            <p class="text-xs text-[#4b0014]">
                🔒 Data Anda aman dan tidak akan dibagikan kepada pihak ketiga
            </p>
        </div>
    </div>
</div>
@endsection
