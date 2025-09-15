<?php

namespace App\Http\Controllers;

use App\Services\FinancialMetricsService;

class GraphController extends Controller
{
    public function index()
    {
        $path = public_path('sample_data.csv');
        $dates = [];
        $equities = [];

        if (file_exists($path)) {
            if (($handle = fopen($path, 'r')) !== false) {
                $header = fgetcsv($handle); // skip header
                while (($row = fgetcsv($handle)) !== false) {
                    // Expecting: date,pnl,dd,equity
                    if (count($row) >= 4) {
                        $dates[] = $row[0];
                        $equities[] = (float) $row[3];
                    }
                }
                fclose($handle);
            }
        }

        return view('graph.index', [
            'labels' => $dates,
            'data' => $equities,
        ]);
    }

    public function results(FinancialMetricsService $metricsService)
    {
        $path = public_path('sample_data.csv');
        $pnl = [];
        $dd = [];

        if (file_exists($path)) {
            if (($handle = fopen($path, 'r')) !== false) {
                $header = fgetcsv($handle); // date,pnl,dd,equity
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 3) {
                        $pnl[] = (float) $row[1];
                        $dd[] = (float) $row[2];
                    }
                }
                fclose($handle);
            }
        }

        $annualReturn = null;
        $sharpe = null;
        $maxDrawdown = null;
        $calmar = null;

        if ($pnl && $dd) {
            $annualReturn = $metricsService->calculateAnnualReturn($pnl);
            $sharpe = $metricsService->calculateSharpeRatio($pnl);
            $maxDrawdown = $metricsService->calculateMaxDrawdown($dd);
            $calmar = $metricsService->calculateCalmarRatio($annualReturn, $maxDrawdown);
        }

        return view('graph.results', [
            'annualReturn' => $annualReturn,
            'sharpe' => $sharpe,
            'maxDrawdown' => $maxDrawdown,
            'calmar' => $calmar,
        ]);
    }
}
