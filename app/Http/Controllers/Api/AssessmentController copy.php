<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\AssessmentDetail;
use Illuminate\Support\Carbon;

class AssessmentController extends Controller
{
    public function index()
    {
        return response()->json(
            $assessments = Assessment::with([
                'user',
                'details.criteria'
            ])->latest()->get()
        );
    }

    public function dashboard(Request $request)
    {
        $status = $request->query('status', 'approved');

        $assessments = Assessment::with([
            'user',
            'details.criteria'
        ])
            ->where('status', $status)
            ->get();

        $result = $assessments->map(function ($assessment) {
            $totalScore = 0;
            $totalWeight = 0;

            foreach ($assessment->details as $detail) {
                $weight = $detail->criteria->weight;

                $totalScore += $detail->score * $weight;
                $totalWeight += $weight;
            }

            $finalScore = $totalWeight > 0
                ? round($totalScore / $totalWeight, 2)
                : 0;

            return [
                'id' => $assessment->id,
                'name' => $assessment->user->name,
                'score' => $finalScore,
                'status' => $assessment->status,
                'details' => $assessment->details->map(function ($d) {
                    return [
                        'criteria' => $d->criteria->name,
                        'score' => $d->score,
                        'weight' => $d->criteria->weight,
                    ];
                }),
            ];
        });

        return response()->json($result);
    }
    public function store(Request $request)
    {
        $request->validate([
            'details' => 'required|array',
            'details.*.criteria_id' => 'required|exists:criteria,id',
            'details.*.score' => 'required|integer|min:1|max:5',
        ]);

        $user = $request->user(); // dari token

        $assessment = Assessment::create([
            'user_id' => $user->id,
            'status' => 'submitted',
        ]);

        foreach ($request->details as $item) {
            AssessmentDetail::create([
                'assessment_id' => $assessment->id,
                'criteria_id' => $item['criteria_id'],
                'score' => $item['score'],
            ]);
        }

        return response()->json([
            'message' => 'Berhasil disimpan',
        ]);
    }

    public function approve($id, Request $request)
    {
        $assessment = Assessment::findOrFail($id);

        $assessment->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => Carbon::now(),
        ]);

        return response()->json(['message' => 'Approved']);
    }

    public function reject($id, Request $request)
    {
        $assessment = Assessment::findOrFail($id);

        $assessment->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => Carbon::now(),
        ]);

        return response()->json(['message' => 'Rejected']);
    }
}
