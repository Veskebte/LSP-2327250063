<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;

class ScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        Scholarship::create([
            'title' => 'Beasiswa Prestasi Akademik',
            'thumbnail' => '',
            'category' => 'full-scholarship',
            'description' => 'Beasiswa bagi mahasiswa dengan prestasi akademik tinggi.',
            'minimum_gpa' => 3.50,
            'quota' => 30,
            'registration_fee' => 100000,
            'bank_name' => 'Bank BCA',
            'account_number' => '1234567890',
            'account_name' => 'BeasiswaKu',
            'registration_start' => '2026-07-01',
            'registration_end' => '2026-08-31',
            'status' => 'open'
        ]);

        Scholarship::create([
            'title' => 'Beasiswa Bantuan Pendidikan',
            'thumbnail' => '',
            'category' => 'partial-scholarship',
            'description' => 'Beasiswa bagi mahasiswa kurang mampu.',
            'minimum_gpa' => 3.00,
            'quota' => 50,
            'registration_fee' => 30000,
            'bank_name' => 'Bank BCA',
            'account_number' => '1234567890',
            'account_name' => 'BeasiswaKu',
            'registration_start' => '2026-07-01',
            'registration_end' => '2026-08-15',
            'status' => 'open'
        ]);
    }
}
