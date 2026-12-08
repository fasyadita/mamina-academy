<?php

namespace App\Http\Controllers;

use App\Models\AssessmentUser;
use App\Models\BusinessType;
use App\Models\CategoryQuestion;
use App\Models\CategoryResult;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Tampilan utama Dashboard CMS
     */
    /**
     * Tampilan utama Dashboard CMS
     */
    public function dashboard(Request $request)
    {
        $businessTypes = BusinessType::orderBy('id')->get();
        $categoryQuestions = CategoryQuestion::withCount('questions')->orderBy('id')->get();
        $questions = Question::with('category')->orderBy('id')->get();

        $totalAssessments = AssessmentUser::count();
        $recentAssessments = AssessmentUser::with(['businessType', 'categoryResult'])
            ->latest('created_at')
            ->take(5)
            ->get();

        // Data lengkap untuk tab "Hasil Asesment" (dengan pencarian, filter profil & pagination)
        $usersQuery = AssessmentUser::with(['businessType', 'categoryResult'])
            ->whereNotNull('wife_score')
            ->latest('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $usersQuery->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('wife_name', 'like', "%{$search}%")
                    ->orWhere('husband_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('result_id')) {
            $usersQuery->where('result_id', $request->result_id);
        }

        $users = $usersQuery->paginate(10)->withQueryString();

        // Hitung distribusi profil hasil asesmen
        $allProfiles = CategoryResult::all();
        $profileCounts = AssessmentUser::select('result_id', DB::raw('count(*) as total'))
            ->groupBy('result_id')
            ->pluck('total', 'result_id');

        $profileStats = $allProfiles->map(function ($p) use ($profileCounts, $totalAssessments) {
            $count = $profileCounts[$p->id] ?? 0;
            $percent = $totalAssessments > 0 ? round(($count / $totalAssessments) * 100) : 0;
            return [
                'id' => $p->id,
                'name' => $p->category_name,
                'count' => $count,
                'percent' => $percent,
            ];
        });

        return view('admin.dashboard', [
            'businessTypes'     => $businessTypes,
            'categoryQuestions' => $categoryQuestions,
            'questions'         => $questions,
            'totalAssessments'  => $totalAssessments,
            'recentAssessments' => $recentAssessments,
            'profileStats'      => $profileStats,
            'categoryResults'   => $allProfiles,
            'users'             => $users,
        ]);
    }

    // ==========================================
    // CRUD BUSINESS TYPE
    // ==========================================
    public function storeBusinessType(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
        ]);

        $item = BusinessType::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Business Type berhasil ditambahkan',
            'data'    => $item,
        ]);
    }

    public function updateBusinessType(Request $request, $id)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
        ]);

        $item = BusinessType::findOrFail($id);
        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Business Type berhasil diperbarui',
            'data'    => $item,
        ]);
    }

    public function destroyBusinessType($id)
    {
        $item = BusinessType::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Business Type berhasil dihapus',
        ]);
    }

    // ==========================================
    // CRUD CATEGORY QUESTION
    // ==========================================
    public function storeCategoryQuestion(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'role'          => 'required|in:wife,husband',
        ]);

        $item = CategoryQuestion::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category Question berhasil ditambahkan',
            'data'    => $item,
        ]);
    }

    public function updateCategoryQuestion(Request $request, $id)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'role'          => 'required|in:wife,husband',
        ]);

        $item = CategoryQuestion::findOrFail($id);
        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category Question berhasil diperbarui',
            'data'    => $item,
        ]);
    }

    public function destroyCategoryQuestion($id)
    {
        $item = CategoryQuestion::findOrFail($id);
        // Hapus juga pertanyaan yang terkait
        Question::where('category_id', $id)->delete();
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category Question beserta pertanyaannya berhasil dihapus',
        ]);
    }

    // ==========================================
    // CRUD QUESTION
    // ==========================================
    public function storeQuestion(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:category_question,id',
            'question'    => 'required|string',
        ]);

        $item = Question::create($validated);
        $item->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan berhasil ditambahkan',
            'data'    => $item,
        ]);
    }

    public function updateQuestion(Request $request, $id)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:category_question,id',
            'question'    => 'required|string',
        ]);

        $item = Question::findOrFail($id);
        $item->update($validated);
        $item->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan berhasil diperbarui',
            'data'    => $item,
        ]);
    }

    public function destroyQuestion($id)
    {
        $item = Question::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan berhasil dihapus',
        ]);
    }
}
