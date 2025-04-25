<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Client;
use App\Helpers\ClientHelper;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $company = fake()->unique()->company();

        return [
            'contact_person'=>fake()->name(),
            'company'=> $company,
            'abn'=> ClientHelper::generateValidABN(),
            'phone'=> fake()->phoneNumber(),
            'email'=> ClientHelper::generateCompanyEmail($company),
            'logo'=> ClientHelper::generateLogoUrl($company),
            'website'=> ClientHelper::generateCompanyDomain($company),
            'address'=> fake()->address(),
        ];
    }
}
