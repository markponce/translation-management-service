<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Performance Tuning: Disable Query Log and Events
        DB::disableQueryLog();
        DB::connection()->unsetEventDispatcher();

        $this->command->info('Fetching Locales and Tags...');

        // Fetch IDs to avoid querying inside the loop
        $locales = DB::table('locales')->pluck('code', 'id')->toArray(); // [1 => 'en', 2 => 'fr']
        $tagIds = DB::table('tags')->pluck('id')->toArray();

        if (empty($locales) || empty($tagIds)) {
            $this->command->error('Error: Please seed Locales and Tags first.');
            return;
        }

        $totalKeys = 100000;
        $batchSize = 2000; // Smaller batch size prevents RAM spikes
        $faker = \Faker\Factory::create();

        $this->command->info("Starting massive seed of {$totalKeys} keys...");

        $bar = $this->command->getOutput()->createProgressBar($totalKeys);
        $bar->start();

        // 2. The Big Loop
        for ($i = 0; $i < $totalKeys; $i += $batchSize) {

            $keysData = [];
            $translationsData = [];
            $pivotData = [];

            // A. Prepare Keys Batch
            for ($j = 0; $j < $batchSize; $j++) {
                $keysData[] = [
                    'name' => "app.feature.{$i}_{$j}." . Str::random(8), // e.g. app.feature.100_1.xYz
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // B. Insert Keys & Get Starting ID
            // We use insert() for speed, but we need the IDs.
            // Since IDs auto-increment sequentially, we can fetch the last ID and calculate backwards.
            DB::table('translation_keys')->insert($keysData);

            // Get the ID of the last inserted row
            $lastId = DB::getPdo()->lastInsertId();
            // Calculate the first ID of this batch
            $firstId = $lastId - count($keysData) + 1;

            // C. Prepare Translations & Tags using the calculated IDs
            foreach ($keysData as $index => $key) {
                $currentKeyId = $firstId + $index;

                // 1. Create Translation for EACH Locale
                foreach ($locales as $localeId => $localeCode) {
                    $translationsData[] = [
                        'translation_key_id' => $currentKeyId,
                        'locale_id' => $localeId,
                        // Generate realistic content for FullText search testing
                        'content' => $this->generateContent($faker, $localeCode),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // 2. Randomly assign 1 or 2 tags per key
                $randomTags = (array) array_rand(array_flip($tagIds), rand(1, 2));
                foreach ($randomTags as $tagId) {
                    $pivotData[] = [
                        'translation_key_id' => $currentKeyId,
                        'tag_id' => $tagId,
                    ];
                }
            }

            // D. Bulk Insert the Relations
            // Using array_chunk again on the massive translations array to be safe
            foreach (array_chunk($translationsData, 5000) as $chunk) {
                DB::table('translations')->insert($chunk);
            }

            foreach (array_chunk($pivotData, 5000) as $chunk) {
                DB::table('tag_translation_key')->insert($chunk);
            }

            $bar->advance($batchSize);
        }

        $bar->finish();
        $this->command->info("\nSeeding Complete!");
    }

    /**
     * Helper to generate locale-aware dummy content
     */
    private function generateContent($faker, $code): string
    {
        $text = $faker->catchPhrase() . ' ' . $faker->realText(30);
        return match ($code) {
            'fr' => "FR: Le " . $text,
            'es' => "ES: El " . $text,
            default => "EN: The " . $text,
        };
    }
}
