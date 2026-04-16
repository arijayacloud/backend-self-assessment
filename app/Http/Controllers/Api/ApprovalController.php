<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assessment;

class ApprovalController extends Controller
{
    // ✅ APPROVE
    public function approve(Request $request, $id)
    {
        $user = $request->user();

        // 🔒 ROLE CHECK
        if ($user->role !== 'kepsek') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $a = Assessment::findOrFail($id);

        // ❗ CEGAH APPROVE ULANG
        if ($a->status !== 'submitted') {
            return response()->json([
                'message' => 'Sudah diproses'
            ], 400);
        }

        $a->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        return response()->json(['message' => 'Approved']);
    }

    // ❌ REJECT
    public function reject(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role !== 'kepsek') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $a = Assessment::findOrFail($id);

        if ($a->status !== 'submitted') {
            return response()->json([
                'message' => 'Sudah diproses'
            ], 400);
        }

        $a->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approved_at' => now(),
            // 'rejection_note' => $request->note ?? null
        ]);

        return response()->json(['message' => 'Rejected']);
    }

    // 📋 LIST UNTUK KEPSEK
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'kepsek') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = Assessment::with('user')
            ->latest()
            ->get();

        return response()->json($data);
    }
}