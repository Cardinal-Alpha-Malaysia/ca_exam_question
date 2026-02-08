<?php

namespace App\Http\Controllers;

use App\Models\Fund;
use App\Models\Investment;
use App\Models\Investor;
use Illuminate\Support\Facades\Session;
use RestHelper;

class InvestmentController extends Controller
{
    public function index()
    {
        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'investments';

        $response = RestHelper::get($endpoint, $header);

        if ($response->status() == 200) {
            $data = $response->json();
            $this->syncInvestmentsToDb($data);
            return view('investment.index', compact('data'));
        }

        return redirect()->route('dashboard')->with('error', 'Failed to fetch investments. ' . $response->body());
    }

    public function show($id)
    {
        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'investments/' . $id;

        $response = RestHelper::get($endpoint, $header);

        if ($response->status() == 200) {
            $data = $response->json();
            $data = isset($data['data']) ? $data['data'] : $data;
            return view('investment.show', compact('data'));
        }

        return redirect()->route('investments.index')->with('error', 'Failed to fetch investment. ' . $response->body());
    }

    /**
     * Sync API investment list to local investments table (from index only).
     */
    private function syncInvestmentsToDb(array $data): void
    {
        $items = isset($data['data']) ? $data['data'] : (is_array($data) ? $data : []);
        foreach ($items as $row) {
            $this->syncInvestmentToDb($row);
        }
    }

    /**
     * Sync a single API investment row to local investments table (and nested fund/investor).
     */
    private function syncInvestmentToDb(array $row): void
    {
        if (empty($row['id'])) {
            return;
        }
        $fund = $row['fund'] ?? null;
        $investor = $row['investor'] ?? null;
        if ($fund && !empty($fund['id'])) {
            Fund::updateOrCreate(
                ['id' => $fund['id']],
                [
                    'name' => $fund['name'] ?? '',
                    'created_at' => $fund['created_at'] ?? now(),
                    'updated_at' => $fund['updated_at'] ?? now(),
                ]
            );
        }
        if ($investor && !empty($investor['id'])) {
            Investor::updateOrCreate(
                ['id' => $investor['id']],
                [
                    'name' => $investor['name'] ?? '',
                    'email' => $investor['email'] ?? '',
                    'contact_number' => $investor['contact_number'] ?? null,
                    'created_at' => $investor['created_at'] ?? now(),
                    'updated_at' => $investor['updated_at'] ?? now(),
                ]
            );
        }
        $fundId = $fund['id'] ?? $row['fund_id'] ?? null;
        $investorId = $investor['id'] ?? $row['investor_id'] ?? null;
        if (!$fundId || !$investorId) {
            return;
        }
        Investment::updateOrCreate(
            ['id' => $row['id']],
            [
                'uid' => $row['uid'] ?? null,
                'start_date' => $row['start_date'] ?? null,
                'capital_amount' => $row['capital_amount'] ?? null,
                'status' => $row['status'] ?? null,
                'fund_id' => $fundId,
                'investor_id' => $investorId,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]
        );
    }
}
