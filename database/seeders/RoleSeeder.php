<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Модератор', 'moderator'], ['Читатель', 'reader']] as [$name, $slug]) {
            Role::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
