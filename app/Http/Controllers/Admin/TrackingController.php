<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TrackingController extends Controller
{

    public function index(Request $request)
    {
        $start = $request->start_date ?? now()->startOfMonth()->toDateString();
        $end   = $request->end_date ?? now()->toDateString();


        $users = \App\Models\User::where('role', 'guru')
            ->get()
            ->map(function ($user) use ($start, $end) {

                $assignmentQuery = DB::table('questionnaire_user')
                    ->where('user_id', $user->id);

                if ($start) {
                    $assignmentQuery->whereDate('assigned_date', '>=', $start);
                }

                if ($end) {
                    $assignmentQuery->whereDate('assigned_date', '<=', $end);
                }

                // 🔥 total assignment (per hari)
                $totalAssigned = $assignmentQuery
                    ->selectRaw('COUNT(DISTINCT assigned_date) as total')
                    ->value('total');

                // 🔥 ambil tanggal last assign (distinct)
                $lastAssigned = DB::table('questionnaire_user')
                    ->where('user_id', $user->id)
                    ->when($start, fn($q) => $q->whereDate('assigned_date', '>=', $start))
                    ->when($end, fn($q) => $q->whereDate('assigned_date', '<=', $end))
                    ->max('assigned_date');


                // 🔥 completed
                $completed = \App\Models\Assessment::where('user_id', $user->id)
                    ->whereIn('status', ['submitted', 'approved'])
                    ->count();

                // inject
                $user->total_assigned = $totalAssigned ?? 0;
                $user->completed_assigned = $completed;
                $user->last_assigned_date = $lastAssigned;

                return $user;
            });

        return view('admin.tracking.index', compact('users'));
    }
}
