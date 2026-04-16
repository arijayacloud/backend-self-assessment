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
    // =========================
    // SUBMIT ASSESSMENT
    // =========================
    public function store(Request $request)
    {
        $user = $request->user();

        // ✅ VALIDASI
        $request->validate([
            'details' => 'required|array|min:1',
            'details.*.questionnaire_id' => 'required|exists:questionnaires,id',
            'details.*.score' => 'required|integer|min:1|max:5',
        ]);

        // ❗ CEGAH DOUBLE SUBMIT
        $exists = \App\Models\Assessment::where('user_id', $user->id)
            ->whereDate('created_at', now())
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Sudah submit hari ini'
            ], 400);
        }

        // 🔒 VALIDASI ASSIGNMENT
        $allowedIds = $user->questionnaires()->pluck('questionnaires.id')->toArray();

        DB::beginTransaction();

        try {

            // ✅ BUAT HEADER
            $assessment = \App\Models\Assessment::create([
                'user_id' => $user->id,
                'status' => 'submitted',
                'total_score' => 0
            ]);

            $total = 0;
            $totalWeight = 0;

            foreach ($request->details as $item) {

                // ❗ VALIDASI MILIK USER
                if (!in_array($item['questionnaire_id'], $allowedIds)) {
                    continue;
                }

                $q = \App\Models\Questionnaire::find($item['questionnaire_id']);
                if (!$q) continue;

                $raw = $item['score'];

                // 🔥 LOGIC TYPE
                if ($q->type == 'negative') {
                    $adjusted = 6 - $raw;
                } else {
                    $adjusted = $raw;
                }

                // 🔥 WEIGHT
                $final = $adjusted * $q->weight;

                // 💾 SIMPAN DETAIL
                \App\Models\AssessmentDetail::create([
                    'assessment_id' => $assessment->id,
                    'questionnaire_id' => $q->id,
                    'score' => $raw,
                    'final_score' => $final,
                ]);

                $total += $final;
                $totalWeight += $q->weight;
            }

            // ❗ VALIDASI AKHIR
            if ($totalWeight == 0) {
                DB::rollBack();
                return response()->json(['message' => 'Data tidak valid'], 400);
            }

            // 🎯 NORMALISASI 0–100
            $max = 5 * $totalWeight;
            $score = ($total / $max) * 100;

            $assessment->update([
                'total_score' => round($score, 2)
            ]);

            

            DB::commit();

            return response()->json([
                'message' => 'Berhasil submit',
                'total_score' => round($score, 2)
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Error',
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
