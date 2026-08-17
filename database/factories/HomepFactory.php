<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Homep;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class HomepFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = Homep::class;

    public function definition(): array
    {
        return [
            
        'User_id' =>$this->faker->numberBetween(1,5),
            'Name'=>$this->faker->sentence(),
            'Gmail'=>$this->faker->companyEmail(),
            'Country'=>$this->faker->city(),
            'Phone' =>$this->faker->phoneNumber(),
            'Comment'=>$this->faker->paragraph(1),

        ];
    }
}