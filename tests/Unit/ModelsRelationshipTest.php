<?php

use App\Models\Fund;
use App\Models\Investment;
use App\Models\Investor;

it('an investor has many investments', function () {
    $investor = Investor::factory()->create();
    Investment::factory()->count(2)->create([
        'investor_id' => $investor->id,
    ]);

    expect($investor->investments)->toHaveCount(2);
});

it('a fund has many investments', function () {
    $fund = Fund::factory()->create();
    Investment::factory()->count(3)->create([
        'fund_id' => $fund->id,
    ]);

    expect($fund->investments)->toHaveCount(3);
});

it('an investment belongs to a fund and an investor', function () {
    $investment = Investment::factory()->create();

    $investment->load(['fund', 'investor']);

    expect($investment->fund)->toBeInstanceOf(Fund::class)
        ->and($investment->investor)->toBeInstanceOf(Investor::class);
});

it('casts start_date to a Carbon date and capital_amount to decimal', function () {
    $investment = Investment::factory()->create([
        'start_date' => '2024-06-01',
        'capital_amount' => '12345.67',
    ]);

    expect($investment->start_date)->toBeInstanceOf(\Illuminate\Support\Carbon::class)
        ->and($investment->start_date->format('Y-m-d'))->toBe('2024-06-01')
        ->and((string) $investment->capital_amount)->toBe('12345.67');
});

it('allows mass assignment of fillable attributes', function () {
    $fund = Fund::factory()->create();
    $investor = Investor::factory()->create();

    $data = [
        'uid' => 'uid-123',
        'start_date' => '2024-01-15',
        'capital_amount' => '9999.99',
        'status' => 'active',
        'fund_id' => $fund->id,
        'investor_id' => $investor->id,
    ];

    $investment = Investment::create($data);

    expect($investment->uid)->toBe('uid-123')
        ->and($investment->start_date->format('Y-m-d'))->toBe('2024-01-15')
        ->and((string) $investment->capital_amount)->toBe('9999.99')
        ->and($investment->status)->toBe('active')
        ->and($investment->fund_id)->toBe($fund->id)
        ->and($investment->investor_id)->toBe($investor->id);
});


