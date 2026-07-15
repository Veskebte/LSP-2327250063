<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Agent A',
            'email' => 'agentasch@gmail.com',
            'password' => bcrypt('agent_a'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->call([
            ScholarshipSeeder::class,
        ]);
    }
}
