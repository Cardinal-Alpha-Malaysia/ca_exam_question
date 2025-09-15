<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ExamApiService;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Client\RequestException;

class CollectExamData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'collect:exam-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiService = new ExamApiService();

        try {
            $this->info('Generating token...');
            $apiService->generateToken('test@example.com');

            $this->info('Fetching investors...');
            $apiService->getInvestors();

            $this->info('Fetching funds...');
            $apiService->getFunds();

            $this->info('Fetching investments...');
            $apiService->getInvestments();

            $this->info('Updating investor...');
            $apiService->updateInvestor(1, ['name' => 'Test Investor']);

            $this->info('Updating fund...');
            $apiService->updateFund(1, ['name' => 'Test Fund']);

            $this->info('Updating investment...');
            $apiService->updateInvestment(1, ['status' => 'active']);
        } catch (ValidationException $e) {
            $this->error('Validation failed: '.json_encode($e->errors()));
            return self::INVALID;
        } catch (RequestException $e) {
            $this->error('HTTP request failed: '.$e->getMessage());
            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error('Unexpected error: '.$e->getMessage());
            return self::FAILURE;
        }

        $this->info('All operations completed successfully.');
        return self::SUCCESS;
    }
}
