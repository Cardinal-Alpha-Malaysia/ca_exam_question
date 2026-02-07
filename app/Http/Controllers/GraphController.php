<?php

namespace App\Http\Controllers;

class GraphController extends Controller
{
    public function index()
    {
        $path = public_path('sample_data.csv');

        $chartLabels = [];
        $chartEquity = [];
        $pnl = [];
        $dd = [];

        if (file_exists($path)) {
            $rows = array_map('str_getcsv', file($path));
            array_shift($rows);
            foreach ($rows as $row) {
                if (count($row) >= 4 && $row[0] !== '') {
                    $chartLabels[] = $row[0];
                    $chartEquity[] = (float) $row[3];
                    $pnl[] = (float) $row[1];
                    $dd[] = (float) $row[2];
                }
            }
        }

        $annualReturn = null;
        $sharpeRatio = null;
        $maxDrawdown = null;
        $calmarRatio = null;

        if (count($pnl) > 0) {
            $meanPnl = array_sum($pnl) / count($pnl);
            $annualReturn = $meanPnl * 365;

            $variance = array_sum(array_map(fn ($x) => pow($x - $meanPnl, 2), $pnl)) / count($pnl);
            $stdPnl = $variance > 0 ? sqrt($variance) : 0;
            $sharpeRatio = $stdPnl != 0 ? ($meanPnl / $stdPnl) * sqrt(365) : null;
        }

        if (count($dd) > 0) {
            $maxDrawdown = max($dd);
            $calmarRatio = ($annualReturn !== null && $maxDrawdown != 0)
                ? $annualReturn / abs($maxDrawdown)
                : null;
        }

        return view('graph.index', [
            'chartLabels' => $chartLabels,
            'chartEquity' => $chartEquity,
            'annualReturn' => $annualReturn,
            'sharpeRatio' => $sharpeRatio,
            'maxDrawdown' => $maxDrawdown,
            'calmarRatio' => $calmarRatio,
        ]);
    }
}
