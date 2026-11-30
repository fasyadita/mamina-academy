<?php

namespace App\Http\Controllers;

use App\Models\AssessmentUser;
use App\Models\BusinessType;
use App\Models\CategoryQuestion;
use App\Models\CategoryResult;
use App\Models\Question;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AssessmentController extends Controller
{
    /**
     * Display the assessment home / wizard.
     */
    public function index()
    {
        $businessTypes = BusinessType::orderBy('id')->get(['id', 'business_name']);
        
        $categories = CategoryQuestion::with(['questions' => function ($q) {
            $q->orderBy('id');
        }])->orderBy('id')->get();

        return view('assessment', [
            'businessTypes' => $businessTypes,
            'categories' => $categories,
        ]);
    }

    /**
     * Submit assessment and calculate results.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'wife_name'     => 'required|string|max:255',
            'husband_name'  => 'required|string|max:255',
            'phone'         => 'required|string|max:50',
            'type_id'       => 'required|exists:business_type,id',
            'duration'      => 'required|string|max:255',
            'answers'       => 'required|array', // [question_id => score (1-5)]
        ]);

        // Questions mapping:
        // Cat 1: Kompetensi Klinis (Q1, Q2) -> Istri
        // Cat 2: Menu & Layanan (Q3, Q4) -> Istri
        // Cat 3: Riset & Inovasi (Q5, Q6) -> Istri
        // Cat 4: Rencana Bisnis (Q7, Q8) -> Suami
        // Cat 5: Keuangan & Pembukuan (Q9, Q10) -> Suami
        // Cat 6: Data & Statistik (Q11, Q12) -> Suami

        $answers = $validated['answers'];
        $categories = CategoryQuestion::with('questions')->orderBy('id')->get();

        $dimensionScores = [];
        foreach ($categories as $cat) {
            $sum = 0;
            $count = 0;
            foreach ($cat->questions as $q) {
                $score = isset($answers[$q->id]) ? intval($answers[$q->id]) : 0;
                $sum += $score;
                $count++;
            }
            // Rumus Skor Dimensi (%) = (Total nilai 2 pertanyaan / 10) * 100
            $dimScore = ($count > 0) ? round(($sum / 10) * 100, 2) : 0;
            $dimensionScores[$cat->id] = [
                'name' => $cat->category_name,
                'score' => $dimScore,
                'role' => $cat->id <= 3 ? 'wife' : 'husband',
                'level' => $this->getDimensionLevel($dimScore),
            ];
        }

        // Skor Istri: Rata-rata dari Cat 1 + Cat 2 + Cat 3 (÷ 3)
        $wifeScore = round(($dimensionScores[1]['score'] + $dimensionScores[2]['score'] + $dimensionScores[3]['score']) / 3, 2);

        // Skor Suami: Rata-rata dari Cat 4 + Cat 5 + Cat 6 (÷ 3)
        $husbandScore = round(($dimensionScores[4]['score'] + $dimensionScores[5]['score'] + $dimensionScores[6]['score']) / 3, 2);

        // Penentuan Profil Pasangan
        $profileName = $this->determineProfile($wifeScore, $husbandScore);

        $categoryResult = CategoryResult::where('category_name', $profileName)->first();
        $resultId = $categoryResult ? $categoryResult->id : null;

        // Simpan ke DB dalam transaksi
        $user = DB::transaction(function () use ($validated, $resultId, $wifeScore, $husbandScore, $answers) {
            $assessmentUser = AssessmentUser::create([
                'business_name' => $validated['business_name'],
                'wife_name'     => $validated['wife_name'],
                'husband_name'  => $validated['husband_name'],
                'phone'         => $validated['phone'],
                'type_id'       => $validated['type_id'],
                'duration'      => $validated['duration'],
                'result_id'     => $resultId,
                'wife_score'    => $wifeScore,
                'husband_score' => $husbandScore,
            ]);

            foreach ($answers as $qId => $val) {
                Result::create([
                    'user_id'     => $assessmentUser->id,
                    'question_id' => $qId,
                    'score'       => intval($val),
                ]);
            }

            return $assessmentUser;
        });

        return response()->json([
            'success' => true,
            'user' => $user->load(['businessType', 'categoryResult']),
            'wifeScore' => $wifeScore,
            'husbandScore' => $husbandScore,
            'profileName' => $profileName,
            'dimensionScores' => array_values($dimensionScores),
        ]);
    }

    /**
     * Level Rekomendasi per Dimensi
     * ≥ 70% -> Baik / Pertahankan (Hijau)
     * 45% - 69% -> Perlu Ditingkatkan (Kuning)
     * < 45% -> Prioritas Perbaikan (Merah)
     */
    private function getDimensionLevel(float $score): array
    {
        if ($score >= 70) {
            return [
                'status' => 'good',
                'label'  => 'Baik / Pertahankan',
                'color'  => 'emerald',
            ];
        } elseif ($score >= 45) {
            return [
                'status' => 'warning',
                'label'  => 'Perlu Ditingkatkan',
                'color'  => 'amber',
            ];
        } else {
            return [
                'status' => 'danger',
                'label'  => 'Prioritas Perbaikan',
                'color'  => 'rose',
            ];
        }
    }

    /**
     * Penentuan Profil Pasangan
     * 1. Istri ≥ 70% & Suami ≥ 70% → Power Couple
     * 2. Istri ≥ 70% & Suami < 50% → Skill Master
     * 3. Istri < 50% & Suami ≥ 70% → Businessman Tanpa Produk
     * 4. Istri < 50% & Suami < 50% → Dreamer Couple
     * 5. Istri ≥ 60% & Suami ≥ 50% (di luar kondisi di atas) → Growing Couple
     * 6. Kombinasi lainnya → Builder Couple
     */
    private function determineProfile(float $wife, float $husband): string
    {
        if ($wife >= 70 && $husband >= 70) {
            return 'Power Couple';
        }
        if ($wife >= 70 && $husband < 50) {
            return 'Skill Master';
        }
        if ($wife < 50 && $husband >= 70) {
            return 'Businessman Tanpa Produk';
        }
        if ($wife < 50 && $husband < 50) {
            return 'Dreamer Couple';
        }
        if ($wife >= 60 && $husband >= 50) {
            return 'Growing Couple';
        }
        return 'Builder Couple';
    }
}
