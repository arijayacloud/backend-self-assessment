<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuestionnaireController extends Controller
{

    public function my(Request $request)
    {
        $userId = Auth::id();
        $date = $request->date;

        // VALIDASI
        if (!$date) {
            return response()->json([
                'message' => 'Tanggal wajib diisi'
            ], 422);
        }

        $questionnaires = DB::table('questionnaire_user')
            ->join('questionnaires', 'questionnaires.id', '=', 'questionnaire_user.questionnaire_id')
            ->leftJoin('questionnaire_categories', 'questionnaire_categories.id', '=', 'questionnaires.category_id')
            ->where('questionnaire_user.user_id', $userId)
            ->whereDate('questionnaire_user.assigned_date', Carbon::parse($date))
            ->where('questionnaires.is_active', 1)

            ->select(
                'questionnaires.id',
                'questionnaires.name',
                'questionnaires.weight',
                'questionnaire_categories.name as category'
            )
            ->orderBy('questionnaire_categories.name')
            ->get();

        return response()->json($questionnaires);
    }

    public function myQuestionnaireStatus(Request $request)
    {
        $user = $request->user();

        $data = $user->questionnaires()
            ->with('category')
            ->get()
            ->groupBy('category.name');

        $total = $user->questionnaires()->count();
        $completed = $user->questionnaires()
            ->wherePivot('is_completed', 1)
            ->count();

        return response()->json([
            'total' => $total,
            'completed' => $completed,
            'progress' => $total > 0 ? round(($completed / $total) * 100, 2) : 0,
            'data' => $data
        ]);
    }
}
