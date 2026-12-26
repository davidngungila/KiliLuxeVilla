<?php

namespace Database\Seeders;

use App\Models\Keyword;
use Illuminate\Database\Seeder;

class KeywordSeeder extends Seeder
{
    public function run(): void
    {
        $keywords = [
            // Primary keywords
            ['phrase' => 'Luxury villa Tanzania', 'group' => 'primary', 'intent' => 'commercial', 'priority' => 'high', 'target_page' => 'home'],
            ['phrase' => 'Private pool villa Tanzania', 'group' => 'primary', 'intent' => 'commercial', 'priority' => 'high', 'target_page' => 'home'],
            ['phrase' => 'Luxury villa accommodation Tanzania', 'group' => 'primary', 'intent' => 'commercial', 'priority' => 'high', 'target_page' => 'villa'],
            ['phrase' => 'Three bedroom villa Tanzania', 'group' => 'primary', 'intent' => 'commercial', 'priority' => 'medium', 'target_page' => 'rooms'],

            // Location keywords
            ['phrase' => 'Luxury accommodation Ng’ambo', 'group' => 'location', 'intent' => 'commercial', 'priority' => 'medium', 'target_page' => 'location'],
            ['phrase' => 'Private villa Tanzania', 'group' => 'location', 'intent' => 'commercial', 'priority' => 'medium', 'target_page' => 'location'],
            ['phrase' => 'Villa near Kilimanjaro', 'group' => 'location', 'intent' => 'commercial', 'priority' => 'high', 'target_page' => 'location'],
            ['phrase' => 'Luxury holiday villa Tanzania', 'group' => 'location', 'intent' => 'commercial', 'priority' => 'medium', 'target_page' => 'villa'],

            // Commercial keywords
            ['phrase' => 'Book luxury villa Tanzania', 'group' => 'commercial', 'intent' => 'transactional', 'priority' => 'high', 'target_page' => 'booking'],
            ['phrase' => 'Private villa with swimming pool', 'group' => 'commercial', 'intent' => 'transactional', 'priority' => 'high', 'target_page' => 'gallery'],
            ['phrase' => 'Family holiday villa Tanzania', 'group' => 'commercial', 'intent' => 'commercial', 'priority' => 'medium', 'target_page' => 'villa'],
            ['phrase' => 'Luxury villa rental Tanzania', 'group' => 'commercial', 'intent' => 'transactional', 'priority' => 'high', 'target_page' => 'booking'],
        ];

        foreach ($keywords as $keyword) {
            Keyword::updateOrCreate(
                ['phrase' => $keyword['phrase']],
                $keyword + ['source' => 'search_console'],
            );
        }

        $this->command?->info('Seeded '.count($keywords).' keywords across 3 groups.');
    }
}
