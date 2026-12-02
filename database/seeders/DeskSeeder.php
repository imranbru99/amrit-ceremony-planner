<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\AmritPlan::query()->updateOrCreate(
            ['candidate_name' => 'Candidate 1'],
            [
                'candidate_name' => 'Candidate 1',
                'ceremony_on' => '2026-12-02',
                'gurdwara_name' => 'Gurdwara 1',
                'nitnem_ready' => true,
                'guide_name' => 'Guide 1',
                'family_told' => true,
                'prep' => 'Notes for preparation on record 1.'
            ]
        );
        \App\Models\AmritPlan::query()->updateOrCreate(
            ['candidate_name' => 'Candidate 2'],
            [
                'candidate_name' => 'Candidate 2',
                'ceremony_on' => '2026-12-03',
                'gurdwara_name' => 'Gurdwara 2',
                'nitnem_ready' => false,
                'guide_name' => 'Guide 2',
                'family_told' => false,
                'prep' => 'Notes for preparation on record 2.'
            ]
        );
        \App\Models\AmritPlan::query()->updateOrCreate(
            ['candidate_name' => 'Candidate 3'],
            [
                'candidate_name' => 'Candidate 3',
                'ceremony_on' => '2026-12-04',
                'gurdwara_name' => 'Gurdwara 3',
                'nitnem_ready' => true,
                'guide_name' => 'Guide 3',
                'family_told' => true,
                'prep' => 'Notes for preparation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Amritday Gurdwara',
                'reach' => 'desk1@amrit-ceremony-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Amritday Gurdwara',
                'reach' => 'desk2@amrit-ceremony-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Amritday Gurdwara',
                'reach' => 'desk3@amrit-ceremony-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
