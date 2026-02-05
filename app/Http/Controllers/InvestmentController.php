<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class InvestmentController extends Controller
{
    public function index()
    {
        $investments = DB::table('investments AS i')
            ->leftJoin('funds AS f', 'i.fund_id', 'f.id')
            ->leftJoin('investors AS iv', 'i.investor_id', 'iv.id')
            ->select(
                'i.id',
                'i.uid',
                'i.start_date',
                'i.capital_amount',
                'i.status',
                'f.name AS fund_name',
                'iv.name AS investor_name'
            )
            ->orderBy('i.id')
            ->get();
        
        return view('investment.index', compact('investments'));
    }
}
