<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $boards = [
            [
                'name' => 'General Discussion',
                'slug' => 'general-discussion',
                'description' => 'A place for general topics and discussions.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Announcements',
                'slug' => 'announcements',
                'description' => 'Official announcements and news.',
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'name' => 'Support & Help',
                'slug' => 'support-help',
                'description' => 'Get help and support from the community.',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($boards as $board) {
            \App\Models\Board::firstOrCreate(['slug' => $board['slug']], $board);
        }
    }
}
