<?php

use App\Services\ExamApiService;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    Http::preventStrayRequests();
});

it('posts to generate token endpoint', function () {
    Http::fake([
        'https://test.boaal.com/api/token' => Http::response(['token' => 'abc'], 200),
    ]);

    $service = new ExamApiService();
    $response = $service->generateToken('user@example.com');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://test.boaal.com/api/token'
            && $request['email'] === 'user@example.com';
    });

    expect($response->successful())->toBeTrue();
});

it('throws validation exception for invalid email', function () {
    $service = new ExamApiService();
    expect(fn () => $service->generateToken('not-an-email'))
        ->toThrow(ValidationException::class);
});

it('throws request exception on non-200', function () {
    Http::fake([
        'https://test.boaal.com/api/funds' => Http::response(['error' => 'x'], 500),
    ]);

    $service = new ExamApiService();
    expect(fn () => $service->getFunds())->toThrow(\Illuminate\Http\Client\RequestException::class);
});

it('gets investors, funds, and investments', function () {
    Http::fake([
        'https://test.boaal.com/api/investors' => Http::response([['id' => 1]], 200),
        'https://test.boaal.com/api/funds' => Http::response([['id' => 2]], 200),
        'https://test.boaal.com/api/investments' => Http::response([['id' => 3]], 200),
    ]);

    $service = new ExamApiService();

    expect($service->getInvestors()->ok())->toBeTrue()
        ->and($service->getFunds()->ok())->toBeTrue()
        ->and($service->getInvestments()->ok())->toBeTrue();
});

it('updates investor, fund, and investment', function () {
    Http::fake([
        'https://test.boaal.com/api/investors/*' => Http::response([], 200),
        'https://test.boaal.com/api/funds/*' => Http::response([], 200),
        'https://test.boaal.com/api/investments/*' => Http::response([], 200),
    ]);

    $service = new ExamApiService();

    expect($service->updateInvestor(1, ['name' => 'X'])->ok())->toBeTrue()
        ->and($service->updateFund(2, ['name' => 'Y'])->ok())->toBeTrue()
        ->and($service->updateInvestment(3, ['status' => 'active'])->ok())->toBeTrue();
});


