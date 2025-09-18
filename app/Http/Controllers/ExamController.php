<?php

namespace App\Http\Controllers;

use App\Services\FinancialMetricsService;

class ExamController extends Controller
{
    public function index(FinancialMetricsService $metricsService)
    {
        $csv = public_path('sample_data.csv');

        $labels = [];
        $equity = [];
        $pnl = [];
        $dd = [];

        $dataAvailable = false;

        if (file_exists($csv)) {
            if (($h = fopen($csv, 'r')) !== false) {
                $header = fgetcsv($h);
                while (($row = fgetcsv($h)) !== false) {
                    if (count($row) >= 4) {
                        $labels[] = $row[0];
                        $pnl[] = (float) $row[1];
                        $dd[] = (float) $row[2];
                        $equity[] = (float) $row[3];
                    }
                }
                fclose($h);
            }
            $dataAvailable = count($labels) > 0;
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

        return view('exam.index', [
            'dataAvailable' => $dataAvailable,
            'labels' => $labels,
            'equity' => $equity,
            'annualReturn' => $annualReturn,
            'sharpe' => $sharpe,
            'maxDrawdown' => $maxDrawdown,
            'calmar' => $calmar,
        ]);
    }
}


