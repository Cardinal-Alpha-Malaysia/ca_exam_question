<?php

namespace App\Http\Controllers;

class GraphController extends Controller
{
    public function index()
    {
        $csvPath = public_path('sample_data.csv');
        $rows = array_map(fn($line) => str_getcsv($line, ',', '"', ''), file($csvPath));
        $header = array_shift($rows);

        $dates = [];
        $pnls = [];
        $dds = [];
        $equities = [];

        foreach ($rows as $row) {
            $dates[] = $row[0];
            $pnls[] = (float) $row[1];
            $dds[] = (float) $row[2];
            $equities[] = (float) $row[3];
        }

        $count = count($pnls);
        $meanPnl = array_sum($pnls) / $count;

        $variance = array_sum(array_map(fn($x) => ($x - $meanPnl) ** 2, $pnls)) / $count;
        $stdPnl = sqrt($variance);

        $annualReturn = $meanPnl * 365;

        $sharpeRatio = ($meanPnl / $stdPnl) * sqrt(365);

        $maxDrawdown = max($dds);

        $calmarRatio = $maxDrawdown != 0 ? $annualReturn / abs($maxDrawdown) : 0;

        return view('graph.index', compact(
            'dates',
            'equities',
            'annualReturn',
            'sharpeRatio',
            'maxDrawdown',
            'calmarRatio',
        ));
    }
}
