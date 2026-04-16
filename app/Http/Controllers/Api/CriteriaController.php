<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Criteria;

class CriteriaController extends Controller
{
    public function index()
    {
        return response()->json(
            Criteria::all()
        );
    }
}