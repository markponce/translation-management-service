<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = [
            ['code' => 'en', 'name' => 'English'],
            ['code' => 'fr', 'name' => 'French'],
            ['code' => 'es', 'name' => 'Spanish'],
            ['code' => 'de', 'name' => 'German'],
        ];

        $data = collect($locales)->map(function ($locale) {
            return array_merge($locale, [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        })->toArray();

        DB::table('locales')->insertOrIgnore($data);
    }
}
