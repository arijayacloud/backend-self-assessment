<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class TrackingController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'guru')
            ->withCount([
                'questionnaires as total_assigned',
                'questionnaires as completed_assigned' => function ($q) {
                    $q->where('questionnaire_user.is_completed', 1);
                }
            ])
            ->get();

        return view('admin.tracking.index', compact('users'));
    }
}
