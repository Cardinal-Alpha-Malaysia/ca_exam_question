<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

it('runs the command and makes expected API calls', function () {
    Http::preventStrayRequests();

    Http::fake([
        'https://test.boaal.com/api/token' => Http::response(['token' => 'abc'], 200),
        'https://test.boaal.com/api/investors' => Http::response([['id' => 1]], 200),
        'https://test.boaal.com/api/funds' => Http::response([['id' => 2]], 200),
        'https://test.boaal.com/api/investments' => Http::response([['id' => 3]], 200),
        'https://test.boaal.com/api/investors/*' => Http::response([], 200),
        'https://test.boaal.com/api/funds/*' => Http::response([], 200),
        'https://test.boaal.com/api/investments/*' => Http::response([], 200),
    ]);

    $this->artisan('app:collect-exam-data')
        ->assertExitCode(0);

    Http::assertSentCount(7);
});

it('handles HTTP error gracefully', function () {
    Http::preventStrayRequests();

    Http::fake([
        'https://test.boaal.com/api/token' => Http::response(['token' => 'abc'], 200),
        'https://test.boaal.com/api/investors' => Http::response([['id' => 1]], 200),
        'https://test.boaal.com/api/funds' => Http::response(['error' => 'fail'], 500),
    ]);

    $this->artisan('app:collect-exam-data')
        ->expectsOutputToContain('HTTP request failed:')
        ->assertExitCode(1);
});


