<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Participant;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AssessmentController extends Controller
{
    /**
     * Tampilkan halaman assessment
     */
    public function index(Request $request)
    {
        // Buat atau ambil session_id
        $sessionId = $request->session()->get('assessment_session_id');
        
        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
            $request->session()->put('assessment_session_id', $sessionId);
            
            // Buat participant baru
            Participant::create([
                'session_id' => $sessionId
            ]);
        }

        // Ambil semua soal aktif
        $questions = Question::active()->get();

        return view('assessment.index', compact('questions'));
    }

    /**
     * Submit jawaban assessment
     */
    public function submit(Request $request)
    {
        $sessionId = $request->session()->get('assessment_session_id');
        
        if (!$sessionId) {
            return redirect()->route('assessment.index')
                ->with('error', 'Session tidak valid');
        }

        $participant = Participant::where('session_id', $sessionId)->first();
        
        if (!$participant) {
            return redirect()->route('assessment.index')
                ->with('error', 'Participant tidak ditemukan');
        }

        $answers = $request->input('answers', []);
        $totalScore = 0;

        // Simpan setiap jawaban
        foreach ($answers as $questionId => $optionIndex) {
            $question = Question::find($questionId);
            
            if ($question) {
                $score = $question->scores[$optionIndex] ?? 0;
                $totalScore += $score;

                Answer::create([
                    'session_id' => $sessionId,
                    'question_id' => $questionId,
                    'selected_option' => $question->options[$optionIndex],
                    'score' => $score
                ]);
            }
        }

        // Update total score dan level
        $participant->update([
            'total_score' => $totalScore,
            'level_result' => $participant->determineLevelResult()
        ]);

        return redirect()->route('assessment.result');
    }

    /**
     * Tampilkan halaman hasil
     */
    public function result(Request $request)
    {
        $sessionId = $request->session()->get('assessment_session_id');
        
        if (!$sessionId) {
            return redirect()->route('assessment.index')
                ->with('error', 'Silakan ikuti assessment terlebih dahulu');
        }

        $participant = Participant::where('session_id', $sessionId)->first();
        
        if (!$participant || $participant->total_score === 0) {
            return redirect()->route('assessment.index')
                ->with('error', 'Silakan selesaikan assessment terlebih dahulu');
        }

        return view('assessment.result', compact('participant'));
    }

    /**
     * Tampilkan form akses bonus
     */
    public function form(Request $request)
    {
        $sessionId = $request->session()->get('assessment_session_id');
        
        if (!$sessionId) {
            return redirect()->route('assessment.index')
                ->with('error', 'Silakan ikuti assessment terlebih dahulu');
        }

        $participant = Participant::where('session_id', $sessionId)->first();
        
        if (!$participant) {
            return redirect()->route('assessment.index')
                ->with('error', 'Session tidak valid');
        }

        return view('assessment.form', compact('participant'));
    }

    /**
     * Submit form akses bonus
     */
    public function submitForm(Request $request)
    {
        $sessionId = $request->session()->get('assessment_session_id');
        
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'pendidikan_terakhir' => 'required|in:SMA,SMK,D3,S1',
            'minat_karier' => 'required|string',
            'barcode_location' => 'required|string'
        ]);

        $participant = Participant::where('session_id', $sessionId)->first();
        
        if (!$participant) {
            return redirect()->route('assessment.index')
                ->with('error', 'Session tidak valid');
        }

        $participant->update([
            ...$validated,
            'form_completed' => true
        ]);

        return redirect()->route('assessment.download');
    }

    /**
     * Tampilkan halaman download
     */
    public function download(Request $request)
    {
        $sessionId = $request->session()->get('assessment_session_id');
        
        if (!$sessionId) {
            return redirect()->route('assessment.index')
                ->with('error', 'Silakan ikuti assessment terlebih dahulu');
        }

        $participant = Participant::where('session_id', $sessionId)->first();
        
        if (!$participant || !$participant->form_completed) {
            return redirect()->route('assessment.form')
                ->with('error', 'Silakan lengkapi form terlebih dahulu');
        }

        return view('assessment.download', compact('participant'));
    }
}