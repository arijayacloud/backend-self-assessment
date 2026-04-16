<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Models\QuestionnaireCategory;
use App\Models\User;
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

        // dd($categories);
        return view('admin.assign_questionnaire', compact('users', 'categories'));
    }

    public function assignStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'questionnaires' => 'required|array'
        ]);

        $user = User::findOrFail($request->user_id);

        DB::beginTransaction();

        try {

            foreach ($request->questionnaires as $qid) {

                // 🔥 CEGAH DUPLIKAT
                if (!$user->questionnaires()->where('questionnaire_id', $qid)->exists()) {
                    $user->questionnaires()->attach($qid);
                }
            }

            DB::commit();

            return back()->with('success', 'Assignment berhasil');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    public function toggle($id)
    {
        $q = Questionnaire::findOrFail($id);

        $q->update([
            'is_active' => !$q->is_active
        ]);

        return back();
    }
}
