<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\User;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reception = User::where('role', User::ROLE_RECEPTION)->first() ?? User::first();
        $pro = User::where('role', User::ROLE_PRO)->first() ?? User::first();

        $demand1 = Demand::where('demand_code', 'DEM-2026-0001')->first();
        $job1 = $demand1?->demandJobs()->first();

        $demand2 = Demand::where('demand_code', 'DEM-2026-0002')->first();
        $job2 = $demand2?->demandJobs()->first();

        $demand3 = Demand::where('demand_code', 'DEM-2026-0003')->first();
        $job3 = $demand3?->demandJobs()->first();

        $candidates = [
            [
                'candidate_code' => 'CND-2026-0001',
                'first_name' => 'Bikash',
                'middle_name' => 'Kumar',
                'last_name' => 'Thapa',
                'gender' => 'male',
                'date_of_birth' => '1996-04-12',
                'passport_number' => 'PA0849201',
                'passport_issue_date' => '2023-01-15',
                'passport_expiry_date' => '2033-01-14',
                'passport_issue_place' => 'Kathmandu',
                'phone' => '+977-9841234567',
                'alt_phone' => '+977-9811234567',
                'email' => 'bikash.thapa96@gmail.com',
                'district' => 'Kavrepalanchok',
                'province' => 'Bagmati',
                'address' => 'Dhulikhel Ward-4, Kavre',
                'experience_type' => Candidate::EXP_RETURNEE,
                'experience_details' => '3 years shuttering carpenter in Qatar (Al Jaber Group)',
                'medical_status' => Candidate::MEDICAL_FIT,
                'status' => Candidate::STATUS_SELECTED,
                'demand_id' => $demand1?->id,
                'demand_job_id' => $job1?->id,
                'pro_id' => $pro?->id,
                'created_by' => $reception?->id,
                'notes' => 'Passed practical trade test with A grade. Ready for visa submission.',
            ],
            [
                'candidate_code' => 'CND-2026-0002',
                'first_name' => 'Ramesh',
                'middle_name' => null,
                'last_name' => 'Chaudhary',
                'gender' => 'male',
                'date_of_birth' => '1998-08-22',
                'passport_number' => 'PA0911452',
                'passport_issue_date' => '2022-06-10',
                'passport_expiry_date' => '2032-06-09',
                'passport_issue_place' => 'Dang',
                'phone' => '+977-9858012345',
                'alt_phone' => null,
                'email' => 'ramesh.chy@yahoo.com',
                'district' => 'Dang',
                'province' => 'Lumbini',
                'address' => 'Ghorahi Sub-Metropolitan-14',
                'experience_type' => Candidate::EXP_FRESHER,
                'experience_details' => 'Vocational training diploma in structural steel fixing from CTEVT',
                'medical_status' => Candidate::MEDICAL_FIT,
                'status' => Candidate::STATUS_VISA_APPLIED,
                'demand_id' => $demand1?->id,
                'demand_job_id' => $job1?->id,
                'pro_id' => $pro?->id,
                'created_by' => $reception?->id,
                'notes' => 'Medical fit. Visa applied via employer online portal.',
            ],
            [
                'candidate_code' => 'CND-2026-0003',
                'first_name' => 'Dipak',
                'middle_name' => 'Bahadur',
                'last_name' => 'Karki',
                'gender' => 'male',
                'date_of_birth' => '1992-11-05',
                'passport_number' => 'PA0782390',
                'passport_issue_date' => '2021-03-20',
                'passport_expiry_date' => '2031-03-19',
                'passport_issue_place' => 'Jhapa',
                'phone' => '+977-9803456789',
                'alt_phone' => '+977-9823456789',
                'email' => 'dipak.karki@outlook.com',
                'district' => 'Jhapa',
                'province' => 'Koshi',
                'address' => 'Birtamode-3, Jhapa',
                'experience_type' => Candidate::EXP_RETURNEE,
                'experience_details' => '5 years heavy trailer driver in Saudi Arabia with valid GCC driving license',
                'medical_status' => Candidate::MEDICAL_FIT,
                'status' => Candidate::STATUS_VISA_RECEIVED,
                'demand_id' => $demand2?->id,
                'demand_job_id' => $job2?->id,
                'pro_id' => $pro?->id,
                'created_by' => $reception?->id,
                'notes' => 'GCC license verified. Visa issued, ticketing in progress.',
            ],
            [
                'candidate_code' => 'CND-2026-0004',
                'first_name' => 'Sunita',
                'middle_name' => 'Maya',
                'last_name' => 'Tamang',
                'gender' => 'female',
                'date_of_birth' => '1999-01-30',
                'passport_number' => 'PA1029481',
                'passport_issue_date' => '2024-02-14',
                'passport_expiry_date' => '2034-02-13',
                'passport_issue_place' => 'Makwanpur',
                'phone' => '+977-9861987654',
                'alt_phone' => null,
                'email' => 'sunita.tamang@gmail.com',
                'district' => 'Makwanpur',
                'province' => 'Bagmati',
                'address' => 'Hetauda-8, Makwanpur',
                'experience_type' => Candidate::EXP_FRESHER,
                'experience_details' => 'Completed security guard induction training at Kathmandu Academy',
                'medical_status' => Candidate::MEDICAL_PENDING,
                'status' => Candidate::STATUS_SHORTLISTED,
                'demand_id' => $demand3?->id,
                'demand_job_id' => $job3?->id,
                'pro_id' => $pro?->id,
                'created_by' => $reception?->id,
                'notes' => 'Shortlisted for airport security interview next Monday.',
            ],
            [
                'candidate_code' => 'CND-2026-0005',
                'first_name' => 'Anil',
                'middle_name' => null,
                'last_name' => 'Shrestha',
                'gender' => 'male',
                'date_of_birth' => '2001-07-19',
                'passport_number' => 'PA1154093',
                'passport_issue_date' => '2024-05-01',
                'passport_expiry_date' => '2034-04-30',
                'passport_issue_place' => 'Lalitpur',
                'phone' => '+977-9849112233',
                'alt_phone' => null,
                'email' => 'anil.shrestha@gmail.com',
                'district' => 'Lalitpur',
                'province' => 'Bagmati',
                'address' => 'Patan, Ward-7',
                'experience_type' => Candidate::EXP_FRESHER,
                'experience_details' => 'High school graduate, seeking general overseas employment opportunity',
                'medical_status' => Candidate::MEDICAL_PENDING,
                'status' => Candidate::STATUS_REGISTERED,
                'demand_id' => null,
                'demand_job_id' => null,
                'pro_id' => null,
                'created_by' => $reception?->id,
                'notes' => 'Walk-in registration at reception. Documents verified.',
            ],
        ];

        foreach ($candidates as $data) {
            Candidate::updateOrCreate(['passport_number' => $data['passport_number']], $data);
        }
    }
}
