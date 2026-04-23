<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Models\QuestionnaireCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class QuestionnaireController extends Controller
{
    public function index()
    {
        $data = Questionnaire::with('category')->latest()->get();
        $categories = QuestionnaireCategory::all();

        return view('admin.questionnaires.index', compact('data', 'categories'));
    }

    public function create()
    {
        return view('admin.questionnaire_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'weight' => 'required|numeric'
        ]);

        Questionnaire::create($request->all());

        return redirect('/admin/questionnaires')->with('success', 'Created');
    }

    public function edit($id)
    {
        $item = Questionnaire::findOrFail($id);
        return view('admin.questionnaires.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Questionnaire::findOrFail($id);

        $item->update($request->all());

        return redirect('/admin/questionnaires')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        Questionnaire::findOrFail($id)->delete();

        return back()->with('success', 'Deleted');
    }


    public function assignForm()
    {
        $users = \App\Models\User::where('role', 'guru')->get();

        $categories = QuestionnaireCategory::with(['questionnaires' => function ($q) {
            $q->where('is_active', 1)
                ->whereNotNull('category_id');
        }])->get();

        $assignedToday = DB::table('questionnaire_user')
            ->select('user_id')
            ->whereDate('assigned_date', today())
            ->pluck('user_id')
            ->toArray();

        // dd($categories);
        return view('admin.assign_questionnaire', compact('users', 'categories', 'assignedToday'));
    }


    public function assignStore(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'questionnaires' => 'required|array',
        ]);

        $today = Carbon::today();

        DB::beginTransaction();

        try {

            foreach ($request->user_ids as $userId) {

                // 🔥 CEK SUDAH ASSIGN HARI INI BELUM
                $alreadyAssigned = DB::table('questionnaire_user')
                    ->where('user_id', $userId)
                    ->whereDate('assigned_date', $today)
                    ->exists();

                if ($alreadyAssigned) {
                    continue; // skip user ini
                }

                foreach ($request->questionnaires as $qid) {

                    DB::table('questionnaire_user')->insert([
                        'user_id' => $userId,
                        'questionnaire_id' => $qid,
                        'assigned_date' => $today,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', 'Assignment berhasil (1x per hari)');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
    // public function assignStore(Request $request)
    // {
    //     $request->validate([
    //         'user_ids' => 'required|array',
    //         'user_ids.*' => 'exists:users,id',
    //         'questionnaires' => 'required|array',
    //         'questionnaires.*' => 'exists:questionnaires,id',
    //     ]);

    //     DB::beginTransaction();

    //     try {

    //         foreach ($request->user_ids as $userId) {

    //             $user = \App\Models\User::find($userId);

    //             foreach ($request->questionnaires as $qid) {

    //                 // 🔥 CEGAH DUPLIKAT
    //                 if (!$user->questionnaires()->where('questionnaire_id', $qid)->exists()) {
    //                     $user->questionnaires()->attach($qid);
    //                 }
    //             }
    //         }

    //         DB::commit();

    //         return back()->with('success', 'Assignment berhasil ke beberapa guru');
    //     } catch (\Exception $e) {

    //         DB::rollBack();

    //         return back()->with('error', $e->getMessage());
    //     }
    // }

    public function toggle($id)
    {
        $q = Questionnaire::findOrFail($id);

        $q->update([
            'is_active' => !$q->is_active
        ]);

        return back();
    }
}
