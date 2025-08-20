<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full access to all areas of the bulletin board system.',
            ],
            [
                'name' => 'moderator',
                'display_name' => 'Moderator',
                'description' => 'Can moderate posts, manage topics, and perform basic administrative tasks.',
            ],
            [
                'name' => 'registered',
                'display_name' => 'Registered User',
                'description' => 'Can create topics, reply to posts, and participate in discussions.',
            ],
            [
                'name' => 'guest',
                'display_name' => 'Guest',
                'description' => 'Can only view public topics and posts.',
            ],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
