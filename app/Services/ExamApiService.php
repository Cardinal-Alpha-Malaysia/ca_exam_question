<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ExamApiService
{
    private $baseUrl;
    private $paths;
    private $token;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.exam.base_url'), '/');
        $this->paths = config('services.exam.paths');
    }

    public function generateToken($email)
    {
        $validator = Validator::make(['email' => $email], [
            'email' => ['required', 'email'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $response = Http::post($this->baseUrl . $this->paths['token'], [
            'email' => $email,
        ]);

        $response->throw();

        return $response;
    }

    public function getInvestors()
    {
        $response = Http::get($this->baseUrl . $this->paths['investors']);

        $response->throw();

        return $response;
    }

    public function getFunds()
    {
        $response = Http::get($this->baseUrl . $this->paths['funds']);

        $response->throw();

        return $response;
    }

    public function getInvestments()
    {
        $response = Http::get($this->baseUrl . $this->paths['investments']);

        $response->throw();

        return $response;
    }

    public function updateInvestor($id, $data)
    {
        $validator = Validator::make(['id' => $id, 'data' => $data], [
            'id' => ['required', 'integer', 'min:1'],
            'data' => ['required', 'array', 'min:1'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $response = Http::put($this->baseUrl . $this->paths['investors'] . '/' . $id, $data);

        $response->throw();

        return $response;
    }

    public function updateFund($id, $data)
    {
        $validator = Validator::make(['id' => $id, 'data' => $data], [
            'id' => ['required', 'integer', 'min:1'],
            'data' => ['required', 'array', 'min:1'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $response = Http::put($this->baseUrl . $this->paths['funds'] . '/' . $id, $data);

        $response->throw();

        return $response;
    }

    public function updateInvestment($id, $data)
    {
        $validator = Validator::make(['id' => $id, 'data' => $data], [
            'id' => ['required', 'integer', 'min:1'],
            'data' => ['required', 'array', 'min:1'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $response = Http::put($this->baseUrl . $this->paths['investments'] . '/' . $id, $data);

        $response->throw();

        return $response;
    }
}
