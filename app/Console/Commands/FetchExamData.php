<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class FetchExamData extends Command
{
    protected $signature = 'app:fetch-exam-data';

    protected $description = 'Fetch funds, investors, and investments from the exam API';

    public function handle()
    {
        $baseUrl = config('services.exam.url');
        $token = config('services.exam.token');

        $this->info('Fetching data from exam API...');

        // Fetch Funds
        $this->info('Fetching funds...');
        $response = Http::withToken($token)->get("{$baseUrl}/fund");
        $funds = $response->json('data');
        foreach ($funds as $fund) {
            DB::table('funds')->updateOrInsert(
                ['id' => $fund['id']],
                [
                    'name' => $fund['name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
        $this->info('Saved ' . count($funds) . ' funds.');

        // Fetch Investors
        $this->info('Fetching investors...');
        $response = Http::withToken($token)->get("{$baseUrl}/investor");
        $investors = $response->json('data');
        foreach ($investors as $investor) {
            DB::table('investors')->updateOrInsert(
                ['id' => $investor['id']],
                [
                    'name' => $investor['name'],
                    'email' => $investor['email'],
                    'contact_number' => $investor['contact_number'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
        $this->info('Saved ' . count($investors) . ' investors.');

        // Fetch Investments
        $this->info('Fetching investments...');
        $response = Http::withToken($token)->get("{$baseUrl}/investments");
        $investments = $response->json('data');
        foreach ($investments as $investment) {
            DB::table('investments')->updateOrInsert(
                ['id' => $investment['id']],
                [
                    'uid' => $investment['uid'],
                    'start_date' => date('Y-m-d', strtotime($investment['start_date'])),
                    'capital_amount' => $investment['capital_amount'],
                    'status' => $investment['status'],
                    'fund_id' => $investment['fund']['id'],
                    'investor_id' => $investment['investor']['id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
        $this->info('Saved ' . count($investments) . ' investments.');

        $this->info('All data fetched and saved successfully!');
    }
}
