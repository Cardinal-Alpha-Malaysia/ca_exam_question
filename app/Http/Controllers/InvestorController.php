<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvestorRequest;
use App\Http\Requests\UpdateInvestorRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class InvestorController extends Controller
{
    public function index()
    {
        $investors = DB::table('investors')->orderBy('id')->get();

        return view('investor.index', compact('investors'));
    }

    public function create()
    {
        return view('investor.create');
    }

    public function store(StoreInvestorRequest $request)
    {
        $validated = $request->validated();

        $response = Http::withToken(config('services.exam.token'))
            ->post(config('services.exam.url') . '/investor', $validated);

        if ($response->successful()) {
            $data = $response->json('data');
            DB::table('investors')->updateOrInsert(
                ['id' => $data['id']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'contact_number' => $data['contact_number'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            return redirect()->route('investors.index')
                ->with('success', 'Investor created successfully.');
        }

        return back()->withInput()
            ->with('error', 'Failed to create investor: ' . $response->body());
    }

    public function edit($id)
    {
        $investor = DB::table('investors')->where('id', $id)->first();

        if (!$investor) {
            abort(404);
        }

        return view('investor.edit', compact('investor'));
    }

    public function update(UpdateInvestorRequest $request, $id)
    {
        $investor = DB::table('investors')->where('id', $id)->first();

        if (!$investor) {
            abort(404);
        }

        $validated = $request->validated();

        $response = Http::withToken(config('services.exam.token'))
            ->put(config('services.exam.url') . '/investor/' . $id, $validated);

        if ($response->successful()) {
            DB::table('investors')->where('id', $id)->update(
                array_merge($validated, ['updated_at' => now()])
            );

            return redirect()->route('investors.index')
                ->with('success', 'Investor updated successfully.');
        }

        return back()->withInput()
            ->with('error', 'Failed to update investor: ' . $response->body());
    }
}
