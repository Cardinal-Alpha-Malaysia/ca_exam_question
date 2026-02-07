<?php

namespace App\Http\Controllers;

use App\Models\Fund;
use Illuminate\Support\Facades\Session;
use RestHelper;

class FundController extends Controller
{
    public function index()
    {
        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'fund';

        $response = RestHelper::get($endpoint, $header);

        if ($response->status() == 200) {
            $data = $response->json();
            $this->syncFundsToDb($data);
            return view('fund.index', compact('data'));
        }

        return redirect()->route('dashboard')->with('error', 'Failed to fetch funds');
    }

    public function show($id)
    {
        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'fund/' . $id;

        $response = RestHelper::get($endpoint, $header);

        if ($response->status() == 200) {
            $data = $response->json();
            $data = isset($data['data']) ? $data['data'] : $data;
            return view('fund.show', compact('data'));
        }

        return redirect()->route('funds.index')->with('error', 'Failed to fetch fund. ' . $response->body());
    }

    /**
     * Sync API fund list to local funds table.
     */
    private function syncFundsToDb(array $data): void
    {
        $items = isset($data['data']) ? $data['data'] : (is_array($data) ? $data : []);
        foreach ($items as $row) {
            if (empty($row['id'])) {
                continue;
            }
            Fund::updateOrCreate(
                ['id' => $row['id']],
                [
                    'name' => $row['name'] ?? '',
                    'created_at' => $row['created_at'] ?? now(),
                    'updated_at' => $row['updated_at'] ?? now(),
                ]
            );
        }
    }
}
