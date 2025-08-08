<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bname' => 'Gerlie',
            'email' => 'gerlieroiles27@gmail.com',
            'phone' => '+63 963 945 7866',
            'currency' => 'PHP',
            'meta_title' => 'Gerlie - Advance Booking System',
        ];
    }
}
