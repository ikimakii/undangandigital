<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(TemplateSeeder::class);

        User::query()->updateOrCreate(
            ['email' => 'admin@sriwijayainvite.id'],
            [
                'name' => 'Administrator Sriwijaya',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        $this->call(PalembangDemoSeeder::class);
    }
}
