<?php

namespace Database\Seeders;

use App\Models\Homep;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {


        User::factory(4)->create();

           Homep::factory(8)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // homep::create([
        //     'User_id'=>34,
        //     'Name' => 'Tested User',
        //     'Gmail' => 'coded@example.com',
        //     'Country' => 'coded@example.com',
        //     'Phone' => '123456',
        //     'Comment' => 'coded@example.com',
            
        // ]);
        // homep::create([
        //     'User_id'=>23,
        //     'Name' => 'Testing User',
        //     'Gmail' => 'coding@example.com',
        //     'Country' => 'Austria.com',
        //     'Phone' => '777',
        //     'Comment' => 'email.com',
            
        //  ]);
    }
}
