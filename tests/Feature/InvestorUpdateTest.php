<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('updates investor via API with transformations', function () {
    Http::preventStrayRequests();

    Http::fake([
        'https://test.boaal.com/api/investors/5' => Http::response(['ok' => true], 200),
    ]);

    $payload = [
        'name' => '  john doe  ',
        'email' => 'John.Doe@Example.COM',
        'contact_number' => '123456789',
    ];

    $response = $this->actingAs(\App\Models\User::factory()->create())
        ->patchJson(route('investors.update', ['id' => 5]), $payload);

    $response->assertOk()
        ->assertJsonPath('message', 'Investor updated');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://test.boaal.com/api/investors/5'
            && $request->method() === 'PUT'
            && $request['name'] === 'John Doe'
            && $request['email'] === 'john.doe@example.com'
            && $request['contact_number'] === '+123456789';
    });
});

it('returns validation errors for bad input', function () {
    $response = $this->actingAs(\App\Models\User::factory()->create())
        ->patchJson(route('investors.update', ['id' => 1]), [
            'name' => '',
            'email' => 'not-an-email',
        ]);

    $response->assertStatus(422);
});


