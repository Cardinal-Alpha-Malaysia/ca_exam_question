<?php

namespace Database\Factories;

use App\Models\Fund;
use App\Models\Investment;
use App\Models\Investor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Investment>
 */
class InvestmentFactory extends Factory
{
    protected $model = Investment::class;

    public function definition(): array
    {
        return [
            'uid' => $this->faker->uuid(),
            'start_date' => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'capital_amount' => $this->faker->randomFloat(2, 10000, 1000000),
            'status' => $this->faker->randomElement(['active', 'closed', 'pending']),
            'fund_id' => Fund::factory(),
            'investor_id' => Investor::factory(),
        ];
    }
}


