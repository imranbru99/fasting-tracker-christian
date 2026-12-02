<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\EmberFast::query()->updateOrCreate(
            ['fast_name' => 'Fast 1'],
            [
                'fast_name' => 'Fast 1',
                'kept_on' => '2026-12-02',
                'rule_name' => 'ember',
                'kept' => true,
                'broke_with' => 'Broke with 1',
                'hours' => 3,
                'intention' => 'Notes for intention on record 1.'
            ]
        );
        \App\Models\EmberFast::query()->updateOrCreate(
            ['fast_name' => 'Fast 2'],
            [
                'fast_name' => 'Fast 2',
                'kept_on' => '2026-12-03',
                'rule_name' => 'lent',
                'kept' => false,
                'broke_with' => 'Broke with 2',
                'hours' => 7,
                'intention' => 'Notes for intention on record 2.'
            ]
        );
        \App\Models\EmberFast::query()->updateOrCreate(
            ['fast_name' => 'Fast 3'],
            [
                'fast_name' => 'Fast 3',
                'kept_on' => '2026-12-04',
                'rule_name' => 'friday',
                'kept' => true,
                'broke_with' => 'Broke with 3',
                'hours' => 11,
                'intention' => 'Notes for intention on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Emberfast Ministry',
                'reach' => 'desk1@fasting-tracker-christian.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Emberfast Ministry',
                'reach' => 'desk2@fasting-tracker-christian.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Emberfast Ministry',
                'reach' => 'desk3@fasting-tracker-christian.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
