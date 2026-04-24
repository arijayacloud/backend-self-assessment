<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon as SupportCarbon;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $assignments = DB::table('questionnaire_user')
            ->where('user_id', $userId)
            ->selectRaw('created_at as date, COUNT(*) as total_question')
            ->groupBy('created_at')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) use ($userId) {

                $exists = Assessment::where('user_id', $userId)
                    ->whereDate('created_at', Carbon::parse($item->date))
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
