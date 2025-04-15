<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\UserProfile;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserProfile>
 */
class UserProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = UserProfile::class;

    public function definition(): array
    {

        return [
            'company_name' => $this->faker->company,
            'abn' => $this->faker->regexify('[0-9]{11}'),
            'phone' => $this->faker->phoneNumber,
            'email' => $this->faker->unique()->safeEmail,
            'logo' => null,
            'website' => $this->faker->url,
            'account_name' => $this->faker->name,
            'bsb' => $this->faker->numerify('###-###'),
            'account_number' => $this->faker->bankAccountNumber,
            'pay_id' => $this->faker->email,
        ];
    }
}
