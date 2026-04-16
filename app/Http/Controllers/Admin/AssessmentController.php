<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    // 🔒 ROLE CHECK HELPER
    private function authorizeRole()
    {
        $user = Auth::user(); // Get logged-in user
        $role = $user->role;  // Get role
        if (!in_array($role, ['admin', 'kepsek'])) {
            abort(403, 'Unauthorized');
        }
    }

    // 📋 LIST
    public function index()
    {
        $this->authorizeRole();

        $data = Assessment::with('user')
            ->orderByRaw("
                CASE 
                    WHEN status = 'submitted' THEN 1
                    WHEN status = 'approved' THEN 2
                    WHEN status = 'rejected' THEN 3
                END
            ")
            ->latest()
            ->get();

        return view('admin.assessments.index', compact('data'));
    }

    // ✅ APPROVE
    public function approve($id)
    {
        $this->authorizeRole();

        $a = Assessment::findOrFail($id);

        if ($a->status !== 'submitted') {
            return back()->with('error', 'Sudah diproses');
        }
        $user = Auth::user();

        $a->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);

        return back()->with('success', 'Berhasil approve');
    }

    // ❌ REJECT
    public function reject($id)
    {
        $this->authorizeRole();

        $a = Assessment::findOrFail($id);

        if ($a->status !== 'submitted') {
            return back()->with('error', 'Sudah diproses');
        }
        $user = Auth::user();

        $a->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);

        return back()->with('success', 'Berhasil reject');
    }
}
