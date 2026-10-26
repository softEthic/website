<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with local demo data.
     *
     * Password for every seeded account: "password".
     * Full demo data (skills, projects, events, sessions…) is tracked in PLT-APP-08.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'CTM Admin',
            'email' => 'admin@civictechmoncton.test',
        ]);

        User::factory()->create([
            'name' => 'CTM Member',
            'email' => 'member@civictechmoncton.test',
        ]);

        User::factory(10)->create();

        $this->call(CmsSeeder::class);
    }
}
