<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Assessment;
use App\Models\AssessmentDetail;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

    // dd(Auth::user());
        $totalUser = User::count();

        $approved = Assessment::where('status', 'approved')->count();

        $pending = Assessment::where('status', 'submitted')->count();

        $avgScore = AssessmentDetail::avg('score');

        // dd($totalUser, $approved, $pending, $avgScore);

        return view('admin.dashboard', compact(
            'totalUser',
            'approved',
            'pending',
            'avgScore'
        ));
    }
}