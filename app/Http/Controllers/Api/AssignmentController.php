<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $assignments = DB::table('questionnaire_user')
            ->where('user_id', $userId)
            ->selectRaw('assigned_date as date, COUNT(*) as total_question')
            ->groupBy('assigned_date')
            ->orderBy('assigned_date', 'desc')
            ->get()
            ->map(function ($item) use ($userId) {

                $exists = Assessment::where('user_id', $userId)
                    ->whereDate('assigned_date', $item->date)
                    ->exists();

                return [
                    'date' => $item->date,
                    'total_question' => $item->total_question,
                    'status' => $exists ? 'completed' : 'pending',
                ];
            });

        return response()->json($assignments);
    }
}
