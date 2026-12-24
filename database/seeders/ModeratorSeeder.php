<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ModeratorSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('slug', 'moderator')->firstOrFail();

        User::updateOrCreate(
            ['email' => env('MODERATOR_EMAIL', 'moderator@example.com')],
            [
                'name' => env('MODERATOR_NAME', 'Модератор'),
                'password' => Hash::make(env('MODERATOR_PASSWORD', 'moderator123')),
                'role_id' => $role->id,
            ],
        );
    }
}
