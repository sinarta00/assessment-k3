@extends('layout')

@section('title', 'Assessment K3 - Mulai Tes')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg card-shadow p-6 md:p-8 mb-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">
                Self-Assessment K3
            </h2>
            <p class="text-gray-600 text-lg">
                Kenali tingkat kesiapanmu dalam mempelajari Keselamatan dan Kesehatan Kerja
            </p>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-8">
            <p class="text-blue-800">
                <strong>Petunjuk:</strong> Pilih jawaban yang paling sesuai dengan kondisi dan pemahaman Anda saat ini. 
                Tidak ada jawaban yang salah, karena ini adalah assessment untuk mengetahui level kesiapan Anda.
            </p>
        </div>

        <form action="{{ route('assessment.submit') }}" method="POST" id="assessmentForm">
            @csrf
            
            @foreach($questions as $index => $question)
            <div class="mb-8 pb-8 {{ !$loop->last ? 'border-b border-gray-200' : '' }}">
                <div class="mb-4">
                    <span class="inline-block bg-red-100 text-red-900 text-xs font-semibold px-3 py-1 rounded-full mb-2">
                        Pertanyaan {{ $index + 1 }} dari {{ count($questions) }}
                    </span>
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $question->question_text }}
                    </h3>
                </div>

                <div class="space-y-3">
                    @foreach($question->options as $optionIndex => $option)
                    <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-red-400 hover:bg-red-50 transition-all duration-200">
                        <input 
                            type="radio" 
                            name="answers[{{ $question->id }}]" 
                            value="{{ $optionIndex }}"
                            class="radio-custom"
                            required
                        >
                        <span class="ml-3 text-gray-700 font-medium">{{ $option }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach

            <div class="mt-8 text-center">
                <button 
                    type="submit" 
                    class="bg-gradient-to-r from-[#800020] to-[#4b0014] text-white font-bold py-4 px-8 rounded-lg hover:from-[#990033] hover:to-[#5a001a] transform hover:scale-105 transition-all duration-200 shadow-lg"
                >
                    Lihat Hasil Assessment
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('assessmentForm').addEventListener('submit', function(e) {
        const totalQuestions = {{ count($questions) }};
        const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
        
        if (answeredQuestions < totalQuestions) {
            e.preventDefault();
            alert(`Mohon jawab semua pertanyaan. Anda baru menjawab ${answeredQuestions} dari ${totalQuestions} pertanyaan.`);
            return false;
        }
    });
</script>
@endpush
@endsection