<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\AssessmentDetail;
use App\Models\Questionnaire;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    // =========================
    // SUBMIT ASSESSMENT
    // =========================

    public function store(Request $request)
    {
        $userId = Auth::id();
        $date = $request->date;
        $details = $request->details;

        // ===============================
        // VALIDASI BASIC
        // ===============================
        if (!$date) {
            return response()->json(['message' => 'Tanggal wajib diisi'], 422);
        }

        if (!is_array($details) || count($details) == 0) {
            return response()->json(['message' => 'Detail kosong'], 422);
        }

        // ===============================
        // 🔥 ANTI DOUBLE SUBMIT
        // ===============================
        $exists = Assessment::where('user_id', $userId)
            ->whereDate('submitted_at', $date)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Assessment sudah pernah dikirim'
            ], 409);
        }

        DB::beginTransaction();

        try {

            // ===============================
            // 🔥 HITUNG TOTAL SCORE (WEIGHTED)
            // ===============================
            $totalScore = 0;
            $maxScore = 0;
            $assignedCount = DB::table('questionnaire_user')
                ->where('user_id', $userId)
                ->whereDate('assigned_date', $date)
                ->count();

            if (count($details) != $assignedCount) {
                return response()->json([
                    'message' => 'Semua pertanyaan harus diisi'
                ], 422);
            }

            foreach ($details as $d) {

                $questions = Questionnaire::whereIn(
                    'id',
                    collect($details)->pluck('questionnaire_id')
                )->get()->keyBy('id');

                $question = $questions->get($d['questionnaire_id']);

                if (!$question) {
                    throw new \Exception('Question tidak valid');
                }

                

                $score = (int) $d['score'];
                $weight = $question->weight ?? 1;
                // 🔥 HANDLE NEGATIVE QUESTION
                if ($question->type == 'negative') {
                    $score = (5 + 1) - $score; // 🔥 dibalik
                }

                $totalScore += ($score * $weight);
                $maxScore += (5 * $weight);
            }



            $finalScore = $maxScore > 0
                ? ($totalScore / $maxScore) * 100
                : 0;

            // ===============================
            // SIMPAN ASSESSMENT
            // ===============================
            $assessment = Assessment::create([
                'user_id' => $userId,
                // 'assessment_date' => $date,
                'total_score' => $finalScore,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            // ===============================
            // SIMPAN DETAIL
            // ===============================
            foreach ($details as $d) {
                AssessmentDetail::create([
                    'assessment_id' => $assessment->id,
                    'questionnaire_id' => $d['questionnaire_id'],
                    'score' => $d['score'],
                    'final_score' => $d['score'] * ($questions->get($d['questionnaire_id'])->weight ?? 1)
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Berhasil submit',
                'total_score' => $totalScore,
                'final_score' => $finalScore,
                'max_score' => $maxScore,

            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Gagal submit',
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

        $data = Assessment::with(['details'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($data);
    }

    // =========================
    // APPROVE (ADMIN)
    // =========================
    public function approve($id)
    {
        $assessment = Assessment::findOrFail($id);

        if ($assessment->status !== 'pending') {
            return response()->json([
                'message' => 'Assessment sudah diproses'
            ], 400);
        }

        $assessment->update([
            'status' => 'approved',
            'approved_at' => now()
        ]);

        return response()->json([
            'message' => 'Assessment approved'
        ]);
    }

    // =========================
    // REJECT (ADMIN)
    // =========================
    public function reject($id)
    {
        $assessment = Assessment::findOrFail($id);

        if ($assessment->status !== 'pending') {
            return response()->json([
                'message' => 'Assessment sudah diproses'
            ], 400);
        }

        $assessment->update([
            'status' => 'rejected'
        ]);

        return response()->json([
            'message' => 'Assessment rejected'
        ]);
    }

    public function myDashboard(Request $request)
    {
        $user = $request->user();

        $latest = \App\Models\Assessment::with('details.questionnaire')
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        if (!$latest) {
            return response()->json([
                'message' => 'Belum ada data'
            ]);
        }

        return response()->json([
            'total_score' => $latest->total_score,
            'status' => $latest->status,
            'details' => $latest->details->map(function ($d) {
                return [
                    'name' => $d->questionnaire->name,
                    'score' => $d->score,
                    'final_score' => $d->final_score
                ];
            })
        ]);
    }
}
