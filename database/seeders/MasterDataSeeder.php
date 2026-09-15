<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\DocumentType;
use App\Models\ExpenseCategory;
use App\Models\JobCategory;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Countries
        $countries = [
            ['name' => 'Saudi Arabia', 'iso_code' => 'SA', 'dial_code' => '+966', 'currency_code' => 'SAR', 'currency_symbol' => 'SAR', 'status' => 'active'],
            ['name' => 'United Arab Emirates', 'iso_code' => 'AE', 'dial_code' => '+971', 'currency_code' => 'AED', 'currency_symbol' => 'AED', 'status' => 'active'],
            ['name' => 'Qatar', 'iso_code' => 'QA', 'dial_code' => '+974', 'currency_code' => 'QAR', 'currency_symbol' => 'QAR', 'status' => 'active'],
            ['name' => 'Kuwait', 'iso_code' => 'KW', 'dial_code' => '+965', 'currency_code' => 'KWD', 'currency_symbol' => 'KWD', 'status' => 'active'],
            ['name' => 'Bahrain', 'iso_code' => 'BH', 'dial_code' => '+973', 'currency_code' => 'BHD', 'currency_symbol' => 'BHD', 'status' => 'active'],
            ['name' => 'Oman', 'iso_code' => 'OM', 'dial_code' => '+968', 'currency_code' => 'OMR', 'currency_symbol' => 'OMR', 'status' => 'active'],
            ['name' => 'Malaysia', 'iso_code' => 'MY', 'dial_code' => '+60', 'currency_code' => 'MYR', 'currency_symbol' => 'RM', 'status' => 'active'],
            ['name' => 'Japan', 'iso_code' => 'JP', 'dial_code' => '+81', 'currency_code' => 'JPY', 'currency_symbol' => '¥', 'status' => 'active'],
            ['name' => 'South Korea', 'iso_code' => 'KR', 'dial_code' => '+82', 'currency_code' => 'KRW', 'currency_symbol' => '₩', 'status' => 'active'],
            ['name' => 'Romania', 'iso_code' => 'RO', 'dial_code' => '+40', 'currency_code' => 'RON', 'currency_symbol' => 'RON', 'status' => 'active'],
            ['name' => 'Croatia', 'iso_code' => 'HR', 'dial_code' => '+385', 'currency_code' => 'EUR', 'currency_symbol' => '€', 'status' => 'active'],
            ['name' => 'Poland', 'iso_code' => 'PL', 'dial_code' => '+48', 'currency_code' => 'PLN', 'currency_symbol' => 'PLN', 'status' => 'active'],
        ];

        foreach ($countries as $c) {
            Country::updateOrCreate(['iso_code' => $c['iso_code']], $c);
        }

        // 2. Job Categories
        $jobs = [
            ['name' => 'Security Guard', 'code' => 'JOB-SEC', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'General Cleaner', 'code' => 'JOB-CLN', 'skill_level' => JobCategory::SKILL_UNSKILLED, 'status' => 'active'],
            ['name' => 'Electrician', 'code' => 'JOB-ELEC', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Plumber', 'code' => 'JOB-PLMB', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Mason / Bricklayer', 'code' => 'JOB-MASON', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Steel Fixer', 'code' => 'JOB-STFX', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Shuttering Carpenter', 'code' => 'JOB-CARP', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Heavy Vehicle Driver', 'code' => 'JOB-HVDRV', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Light Vehicle Driver', 'code' => 'JOB-LVDRV', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Waiter / Service Crew', 'code' => 'JOB-WAIT', 'skill_level' => JobCategory::SKILL_SEMI_SKILLED, 'status' => 'active'],
            ['name' => 'Cook / Kitchen Staff', 'code' => 'JOB-COOK', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Warehouse Helper', 'code' => 'JOB-WHH', 'skill_level' => JobCategory::SKILL_UNSKILLED, 'status' => 'active'],
            ['name' => 'Scaffolder', 'code' => 'JOB-SCAF', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Welder (6G / MIG)', 'code' => 'JOB-WELD', 'skill_level' => JobCategory::SKILL_SKILLED, 'status' => 'active'],
            ['name' => 'Factory Worker', 'code' => 'JOB-FACT', 'skill_level' => JobCategory::SKILL_UNSKILLED, 'status' => 'active'],
            ['name' => 'Staff Nurse', 'code' => 'JOB-NURSE', 'skill_level' => JobCategory::SKILL_PROFESSIONAL, 'status' => 'active'],
        ];

        foreach ($jobs as $j) {
            JobCategory::updateOrCreate(['code' => $j['code']], $j);
        }

        // 3. Document Types
        $documentTypes = [
            ['name' => 'Original Passport', 'code' => 'passport', 'is_required' => true, 'has_expiry' => true, 'max_file_size_mb' => 10, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'Passport Size Photo (35x45mm)', 'code' => 'photo', 'is_required' => true, 'has_expiry' => false, 'max_file_size_mb' => 5, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'Police Clearance Certificate', 'code' => 'police_report', 'is_required' => true, 'has_expiry' => true, 'max_file_size_mb' => 5, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'GAMCA / Medical Fitness Report', 'code' => 'medical_report', 'is_required' => true, 'has_expiry' => true, 'max_file_size_mb' => 5, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'Driving License', 'code' => 'driving_license', 'is_required' => false, 'has_expiry' => true, 'max_file_size_mb' => 5, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'Professional / Trade Test Certificate', 'code' => 'trade_certificate', 'is_required' => false, 'has_expiry' => false, 'max_file_size_mb' => 5, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'Academic / School Certificate', 'code' => 'academic_certificate', 'is_required' => false, 'has_expiry' => false, 'max_file_size_mb' => 5, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'Experience Certificate', 'code' => 'experience_certificate', 'is_required' => false, 'has_expiry' => false, 'max_file_size_mb' => 5, 'allowed_extensions' => 'pdf,jpg,jpeg,png', 'status' => 'active'],
            ['name' => 'Other Document', 'code' => 'other', 'is_required' => false, 'has_expiry' => false, 'max_file_size_mb' => 15, 'allowed_extensions' => 'pdf,jpg,jpeg,png,webp', 'status' => 'active'],
            ['name' => 'Complete Master Dossier', 'code' => 'complete_dossier', 'is_required' => false, 'has_expiry' => false, 'max_file_size_mb' => 15, 'allowed_extensions' => 'pdf', 'status' => 'active'],
        ];

        foreach ($documentTypes as $d) {
            DocumentType::updateOrCreate(['code' => $d['code']], $d);
        }

        // 4. Expense Categories
        $expenseCategories = [
            ['name' => 'Pre-Medical Screening Fee', 'code' => 'pre_medical', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE, 'status' => 'active'],
            ['name' => 'GAMCA / Biometrics Fee', 'code' => 'gamca_biometrics', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE, 'status' => 'active'],
            ['name' => 'Embassy Attestation Charge', 'code' => 'embassy_attestation', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE, 'status' => 'active'],
            ['name' => 'Visa Stamping & Endorsement', 'code' => 'visa_stamping', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE, 'status' => 'active'],
            ['name' => 'FEIMS / Labour Approval Fee', 'code' => 'feims_labour', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE, 'status' => 'active'],
            ['name' => 'Insurance & Welfare Fund Deposit', 'code' => 'welfare_insurance', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE, 'status' => 'active'],
            ['name' => 'International Air Ticket', 'code' => 'air_ticket', 'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE, 'status' => 'active'],
            ['name' => 'PRO / Sourcing Commission', 'code' => 'pro_commission', 'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY, 'status' => 'active'],
            ['name' => 'Office & Advertisement Overhead', 'code' => 'office_overhead', 'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY, 'status' => 'active'],
        ];

        foreach ($expenseCategories as $e) {
            ExpenseCategory::updateOrCreate(['code' => $e['code']], $e);
        }
    }
}
