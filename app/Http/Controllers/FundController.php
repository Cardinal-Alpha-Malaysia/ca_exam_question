<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class FundController extends Controller
{
    public function index()
    {
        $funds = DB::table('funds')->orderBy('id')->get();

        return view('fund.index', compact('funds'));
    }
}
