<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\UserProfile;
use App\Models\User;
use App\Helpers\ClientHelper;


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
        $company = fake()->unique()->company();

        return [
            'company_name'   => $company,
            'abn'            => ClientHelper::generateValidABN(),
            'phone'          => fake()->phoneNumber(),
            'email'          => ClientHelper::generateCompanyEmail($company),
            'logo'           => ClientHelper::generateLogoUrl($company),
            'website'        => ClientHelper::generateCompanyDomain($company),
            'account_name'   => fake()->name(),
            'bsb'            => fake()->numerify('###-###'),
            'account_number' => fake()->bankAccountNumber(),
            'pay_id'         => fake()->email(),
                ];
    }
}
