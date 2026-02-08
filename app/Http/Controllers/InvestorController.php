<?php

namespace App\Http\Controllers;

use App\Models\Investor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RestHelper;

class InvestorController extends Controller
{
    public function index()
    {
        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'investor';

        $response = RestHelper::get($endpoint, $header);

        if ($response->status() == 200) {
            $data = $response->json();
            $this->syncInvestorsToDb($data);
            return view('investor.index', compact('data'));
        }

        return redirect()->route('dashboard')->with('error', 'Failed to fetch investors. ' . $response->body());
    }

    public function show($id)
    {
        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'investor/' . $id;

        $response = RestHelper::get($endpoint, $header);

        if ($response->status() == 200) {
            $data = $response->json();
            $data = isset($data['data']) ? $data['data'] : $data;
            return view('investor.show', compact('data'));
        }

        return redirect()->route('investors.index')->with('error', 'Failed to fetch investor. ' . $response->body());
    }

    public function search(Request $request)
    {
        $searchType = $request->get('search_type', 'name');
        $value = $request->get('value', '');

        $data = ['data' => []];

        if ($value !== '') {
            $header = [];
            $header['Accept'] = 'application/json';
            $header['Content-Type'] = 'application/json';
            $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

            $endpoint = env('ALPHALINE_API_URL') . 'investor/search?' . http_build_query([
                'search_type' => $searchType,
                'value' => $value,
            ]);

            $response = RestHelper::get($endpoint, $header);

            if ($response->status() != 200) {
                return redirect()->route('investors.search', ['search_type' => $searchType, 'value' => $value])->with('error', 'Failed to search investors. ' . $response->body());
            }

            $data = $response->json();
        }

        return view('investor.search', compact('data', 'searchType', 'value'));
    }

    public function create()
    {
        return view('investor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'contact_number' => 'required|string|max:255',
        ]);

        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'investor';

        $data = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'contact_number' => $request->input('contact_number'),
        ];

        $response = RestHelper::post($endpoint, $header, $data);

        if ($response->status() >= 200 && $response->status() < 300) {
            $resData = $response->json();
            return redirect()->route('investors.index')->with('success', __('Investor created successfully.'));
        }

        return redirect()->route('investors.create')->with('error', 'Failed to create investor. ' . $response->body())->withInput();
    }

    public function edit($id)
    {
        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'investor/' . $id;

        $response = RestHelper::get($endpoint, $header);

        if ($response->status() != 200) {
            return redirect()->route('investors.index')->with('error', 'Failed to fetch investor. ' . $response->body());
        }

        $data = $response->json();
        $data = isset($data['data']) ? $data['data'] : $data;

        return view('investor.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'contact_number' => 'required|string|max:255',
        ]);

        $header = [];
        $header['Accept'] = 'application/json';
        $header['Content-Type'] = 'application/json';
        $header['Authorization'] = 'Bearer ' . Session::get('alphaline_token');

        $endpoint = env('ALPHALINE_API_URL') . 'investor/' . $id;

        $data = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'contact_number' => $request->input('contact_number'),
        ];

        $response = RestHelper::put($endpoint, $header, $data);

        if ($response->status() >= 200 && $response->status() < 300) {
            $resData = $response->json();

            return redirect()->route('investors.show', $id)->with('success', __('Investor updated successfully.'));
        }

        return redirect()->route('investors.edit', $id)->with('error', 'Failed to update investor. ' . $response->body())->withInput();
    }

    /**
     * Sync API investor list to local investors table (from index only).
     */
    private function syncInvestorsToDb(array $data): void
    {
        $items = isset($data['data']) ? $data['data'] : (is_array($data) ? $data : []);
        foreach ($items as $row) {
            $this->syncInvestorToDb($row);
        }
    }

    /**
     * Sync a single API investor row to local investors table.
     */
    private function syncInvestorToDb(array $row): void
    {
        if (empty($row['id'])) {
            return;
        }
        Investor::updateOrCreate(
            ['id' => $row['id']],
            [
                'name' => $row['name'] ?? '',
                'email' => $row['email'] ?? '',
                'contact_number' => $row['contact_number'] ?? null,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]
        );
    }
}
