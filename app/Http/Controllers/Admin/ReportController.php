<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // 🔥 Ambil data ranking (rata-rata per user)
        $data = Assessment::select(
            'users.id',
            'users.name',
            DB::raw('AVG(assessments.total_score) as avg_score'),
            DB::raw('COUNT(assessments.id) as total_assessment')
        )
            ->join('users', 'users.id', '=', 'assessments.user_id')
            ->where('users.role', 'guru')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('avg_score')
            ->get();

        // 🎯 Highlight
        $best = $data->first();
        $worst = $data->last();

        // 📊 Summary
        $avgAll = round($data->avg('avg_score'), 2);

        return view('admin.report.index', compact('data', 'best', 'worst', 'avgAll'));
    }

    public function show($userId)
    {
        $assessments = \App\Models\Assessment::with([
            'details.questionnaire',
            'user'
        ])
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->latest()
            ->get();

        if ($assessments->isEmpty()) {
            return back()->with('error', 'Belum ada data');
        }

        // ambil terbaru
        $latest = $assessments->first();

        // 🎯 summary
        $totalScore = $latest->total_score;

        // 🔥 grouping untuk insight
        $details = $latest->details->map(function ($d) {
            return [
                'name' => $d->questionnaire->name ?? '-',
                'type' => $d->questionnaire->type ?? '-',
                'weight' => $d->questionnaire->weight ?? 0,
                'score' => $d->score,
                'final_score' => $d->final_score,
            ];
        });

        return view('admin.report.detail', compact(
            'latest',
            'details',
            'totalScore'
        ));
    }
}
