<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuruDashboardController extends Controller
{
    public function myQuestionnaireStatus(Request $request)
    {
        $user = $request->user();

        $questionnaires = $user->questionnaires()
            ->with('category')
            ->get()
            ->groupBy(fn ($q) => $q->category->name ?? 'Lainnya');

        $total = $user->questionnaires()->count();

        $completed = $user->questionnaires()
            ->wherePivot('is_completed', 1)
            ->count();

        return response()->json([
            'total_assigned' => $total,
            'completed' => $completed,
            'progress' => $total > 0 ? round(($completed / $total) * 100, 2) : 0,
            'data' => $questionnaires
        ]);
    }
}