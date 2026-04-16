<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    public function my(Request $request)
    {
        $user = $request->user();

        $data = $user->questionnaires()->get();

        return response()->json($data);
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
