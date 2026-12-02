<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PasukPack::query()->updateOrCreate(
            ['pasuk_ref' => 'Pasuk 1'],
            [
                'pasuk_ref' => 'Pasuk 1',
                'clean_on' => '2026-12-02',
                'teacher_name' => 'Teacher 1',
                'attempts' => 3,
                'clean' => true,
                'parasha' => 'Parasha 1',
                'stumble' => 'Notes for where you stumbled on record 1.'
            ]
        );
        \App\Models\PasukPack::query()->updateOrCreate(
            ['pasuk_ref' => 'Pasuk 2'],
            [
                'pasuk_ref' => 'Pasuk 2',
                'clean_on' => '2026-12-03',
                'teacher_name' => 'Teacher 2',
                'attempts' => 7,
                'clean' => false,
                'parasha' => 'Parasha 2',
                'stumble' => 'Notes for where you stumbled on record 2.'
            ]
        );
        \App\Models\PasukPack::query()->updateOrCreate(
            ['pasuk_ref' => 'Pasuk 3'],
            [
                'pasuk_ref' => 'Pasuk 3',
                'clean_on' => '2026-12-04',
                'teacher_name' => 'Teacher 3',
                'attempts' => 11,
                'clean' => true,
                'parasha' => 'Parasha 3',
                'stumble' => 'Notes for where you stumbled on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Pasukmemory Shul',
                'reach' => 'desk1@torah-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Pasukmemory Shul',
                'reach' => 'desk2@torah-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Pasukmemory Shul',
                'reach' => 'desk3@torah-memorization.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
