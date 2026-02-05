<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $tags = [
            ['name' => 'mobile'],
            ['name' => 'desktop'],
            ['name' => 'web'],
        ];

        $data = collect($tags)->map(function ($locale) {
            return array_merge($locale, [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        })->toArray();

        DB::table('tags')->insertOrIgnore($data);
    }
}
