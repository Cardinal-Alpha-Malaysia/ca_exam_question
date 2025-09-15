<?php

namespace App\Services;

class FinancialMetricsService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    private function mean(array $values): float
    {
        if (!count($values)) return 0.0;
        return array_sum($values) / count($values);
    }

    private function stdDev(array $values): float
    {
        $n = count($values);
        if ($n < 2) return 0.0;
        $mean = $this->mean($values);
        $variance = 0.0;
        foreach ($values as $v) {
            $variance += ($v - $mean) * ($v - $mean);
        }
        $variance /= ($n - 1);
        return sqrt($variance);
    }

    public function calculateAnnualReturn($pnlData)    // mean(PnL) × 365
    {
        return $this->mean($pnlData) * 365;
    }

    public function calculateSharpeRatio($pnlData)     // (mean(PnL) / std_dev(PnL)) × √365
    {
        $sd = $this->stdDev($pnlData);
        if ($sd == 0.0) return 0.0;
        return ($this->mean($pnlData) / $sd) * sqrt(365);
    }
    public function calculateMaxDrawdown($ddData)      // Max(DD)
    {
        return max($ddData);
    }

    public function calculateCalmarRatio($annualReturn, $maxDrawdown) // Annual Return / |Max Drawdown|
    {
        return $annualReturn / abs($maxDrawdown);
    }
}
