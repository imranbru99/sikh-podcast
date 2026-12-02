<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\KathaEpisode::query()->updateOrCreate(
            ['katha_title' => 'Katha 1'],
            [
                'katha_title' => 'Katha 1',
                'speaker_name' => 'Speaker 1',
                'ang_or_sakhi' => 'Ang or sakhi 1',
                'heard_on' => '2026-12-02',
                'paused_minute' => 3,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 1.'
            ]
        );
        \App\Models\KathaEpisode::query()->updateOrCreate(
            ['katha_title' => 'Katha 2'],
            [
                'katha_title' => 'Katha 2',
                'speaker_name' => 'Speaker 2',
                'ang_or_sakhi' => 'Ang or sakhi 2',
                'heard_on' => '2026-12-03',
                'paused_minute' => 7,
                'finished' => false,
                'takeaway' => 'Notes for takeaway on record 2.'
            ]
        );
        \App\Models\KathaEpisode::query()->updateOrCreate(
            ['katha_title' => 'Katha 3'],
            [
                'katha_title' => 'Katha 3',
                'speaker_name' => 'Speaker 3',
                'ang_or_sakhi' => 'Ang or sakhi 3',
                'heard_on' => '2026-12-04',
                'paused_minute' => 11,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sikhicast Gurdwara',
                'reach' => 'desk1@sikh-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Sikhicast Gurdwara',
                'reach' => 'desk2@sikh-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Sikhicast Gurdwara',
                'reach' => 'desk3@sikh-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
