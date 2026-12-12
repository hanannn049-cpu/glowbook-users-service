<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\BeauticianProfile;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create 20 customers
        for ($i = 1; $i <= 20; $i++) {
            User::firstOrCreate(
                ['email' => "customer$i@glowbook.test"],
                [
                    'name' => fake()->name(),
                    'password' => Hash::make('GlowBook123'),
                    'role' => 'customer',
                    'is_active' => $i <= 18,
                ]
            );
        }

        // Create 10 beauticians
        $specializations = [
            'Hair Styling',
            'Makeup',
            'Nail Care',
            'Skin Care',
            'Hair Coloring',
        ];

        for ($i = 1; $i <= 10; $i++) {

            $user = User::firstOrCreate(
                ['email' => "beautician$i@glowbook.test"],
                [
                    'name' => fake()->name('female'),
                    'password' => Hash::make('GlowBook123'),
                    'role' => 'beautician',
                    'is_active' => true,
                ]
            );

            $profile = BeauticianProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'specialization' => fake()->randomElement($specializations),
                    'bio' => 'Professional beauty specialist.',
                    'experience_years' => fake()->numberBetween(1, 10),
                ]
            );

            foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'] as $day) {

                $profile->workingHours()->firstOrCreate(
                    ['day' => $day],
                    [
                        'start_time' => '09:00',
                        'end_time' => '17:00',
                    ]
                );
            }
        }
    }
}