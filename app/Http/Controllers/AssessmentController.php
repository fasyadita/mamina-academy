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

        // Urutkan agar semua kategori Istri ('wife') tampil dulu, lalu Suami ('husband')
        $categories = CategoryQuestion::with(['questions' => function ($q) {
            $q->orderBy('id');
        }])
            ->orderByRaw("FIELD(role, 'wife', 'husband')")
            ->orderBy('id')
            ->get();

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
        $categories = CategoryQuestion::with('questions')
            ->orderByRaw("FIELD(role, 'wife', 'husband')")
            ->orderBy('id')
            ->get();

        $dimensionScores = [];
        $wifeScoresList = [];
        $husbandScoresList = [];

        foreach ($categories as $cat) {
            $sum = 0;
            $count = 0;
            foreach ($cat->questions as $q) {
                $score = isset($answers[$q->id]) ? intval($answers[$q->id]) : 0;
                $sum += $score;
                $count++;
            }

            // Skor maksimal per dimensi = jumlah soal * 5
            $maxScore = $count * 5;
            $dimScore = ($maxScore > 0) ? round(($sum / $maxScore) * 100, 2) : 0;
            $role = $cat->role ?? ($cat->id <= 3 ? 'wife' : 'husband');

            if ($role === 'wife') {
                $wifeScoresList[] = $dimScore;
            } else {
                $husbandScoresList[] = $dimScore;
            }

            $dimensionScores[] = [
                'name'  => $cat->category_name,
                'score' => $dimScore,
                'role'  => $role,
                'level' => $this->getDimensionLevel($dimScore),
            ];
        }

        // Rata-rata dinamis sesuai jumlah kategori Istri & Suami
        $wifeScore = count($wifeScoresList) > 0
            ? round(array_sum($wifeScoresList) / count($wifeScoresList), 2)
            : 0;

        $husbandScore = count($husbandScoresList) > 0
            ? round(array_sum($husbandScoresList) / count($husbandScoresList), 2)
            : 0;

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
