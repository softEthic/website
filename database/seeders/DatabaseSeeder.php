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
            'first_name' => 'CTM',
            'last_name' => 'Admin',
            'email' => 'admin@civictechmoncton.test',
        ]);

        User::factory()->create([
            'first_name' => 'CTM',
            'last_name' => 'Member',
            'email' => 'member@civictechmoncton.test',
        ]);

        User::factory(8)->create();
        User::factory(2)->pending()->create();

        $this->call([CmsSeeder::class, SkillSeeder::class]);
    }
}
