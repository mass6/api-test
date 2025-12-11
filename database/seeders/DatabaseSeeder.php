<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 5 companies
        $companies = Company::factory(5)->create();

        // Create 200 users
        $users = User::factory(100)->create();

        // Randomly associate 20-50% of users with each company
        foreach ($companies as $company) {
            // Calculate random percentage between 20% and 50%
            $percentage = rand(5, 20);
            $userCount = (int) round(($percentage / 100) * $users->count());

            // Get random users and associate with company
            $companyUsers = $users->random($userCount);
            foreach ($companyUsers as $user) {
                $user->company_id = $company->id;
                $user->save();
            }

            // Remove assigned users from the pool to avoid duplicate assignments
            $users = $users->diff($companyUsers);
        }

        $this->call([
            PassportClientSeeder::class,
        ]);
    }
}
