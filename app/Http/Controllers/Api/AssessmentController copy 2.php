<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\AssessmentDetail;
use App\Models\Questionnaire;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        // ✅ VALIDASI
        // $request->validate([
        //     'details' => 'required|array|min:1',
        //     'details.*.questionnaire_id' => 'required|exists:questionnaires,id',
        //     'details.*.score' => 'required|integer|min:1|max:5',
        // ]);
        $request->validate([
            'questionnaire_id' => 'required|exists:questionnaires,id',
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.score' => 'required|integer|min:1|max:5',
        ]);

        // ❗ CEGAH DOUBLE SUBMIT (per hari)
        $exists = Assessment::where('user_id', $user->id)
            ->whereDate('created_at', now())
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Anda sudah submit hari ini'
            ], 400);
        }

        // 🔒 AMBIL QUESTIONNAIRE YANG DIIZINKAN
        $allowedIds = $user->questionnaires()->pluck('questionnaires.id')->toArray();

        DB::beginTransaction();

        try {

            // ✅ BUAT HEADER
            $assessment = Assessment::create([
                'user_id' => $user->id,
                'questionnaire_id' => $request->questionnaire_id,
                'status' => 'pending',
                'total_score' => 0,
                'submitted_at' => now(),
                'submit_date' => now()->toDateString(), // 🔥 penting
            ]);

            $total = 0;
            $totalWeight = 0;

            // 🔁 LOOP DETAIL
            foreach ($request->details as $item) {

                // ❗ VALIDASI KEPEMILIKAN
                if (!in_array($item['questionnaire_id'], $allowedIds)) {
                    continue; // skip kalau bukan milik user
                }

                $q = Questionnaire::find($item['questionnaire_id']);
                if (!$q) continue;

                $rawScore = $item['score'];

                // 🔥 IMPROVED NEGATIVE LOGIC
                if ($q->type == 'negative') {
                    $adjustedScore = (6 - $rawScore); // reverse scale
                } else {
                    $adjustedScore = $rawScore;
                }

                // 🔥 APPLY WEIGHT
                $finalScore = $adjustedScore * $q->weight;

                // 💾 SIMPAN DETAIL
                AssessmentDetail::create([
                    'assessment_id' => $assessment->id,
                    'questionnaire_id' => $q->id,
                    'score' => $rawScore,
                    'final_score' => $finalScore,
                ]);

                $total += $finalScore;
                $totalWeight += $q->weight;
            }

            // ❗ HANDLE JIKA TIDAK ADA DATA VALID
            if ($totalWeight == 0) {
                DB::rollBack();

                return response()->json([
                    'message' => 'Tidak ada data valid'
                ], 400);
            }

            // 🎯 HITUNG NILAI (NORMALIZED 0–100)
            $maxScore = 5 * $totalWeight;
            $normalized = ($total / $maxScore) * 100;

            // 💾 UPDATE HEADER
            $assessment->update([
                'total_score' => round($normalized, 2)
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Assessment submitted',
                'total_score' => round($normalized, 2)
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // =========================
    // GET MY ASSESSMENTS
    // =========================
    public function index(Request $request)
    {
        $user = $request->user();

        $data = Assessment::where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($data);
    }

    // =========================
    // APPROVE
    // =========================
    public function approve(Request $request, $id)
    {
        $assessment = Assessment::findOrFail($id);

        if ($assessment->status !== 'pending') {
            return response()->json([
                'message' => 'Sudah diproses'
            ], 400);
        }

        $assessment->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now()
        ]);

        return response()->json([
            'message' => 'Approved'
        ]);
    }

    // =========================
    // REJECT
    // =========================
    public function reject($id)
    {
        $a = Assessment::findOrFail($id);

        $a->update([
            'status' => 'rejected'
        ]);

        return response()->json(['message' => 'Rejected']);
    }
}
