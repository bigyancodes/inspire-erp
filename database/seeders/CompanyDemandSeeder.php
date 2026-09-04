<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\JobCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CompanyDemandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $creator = User::where('role', User::ROLE_SUPERUSER)->first()
            ?? User::first();

        $uae = Country::where('iso_code', 'AE')->first();
        $sa = Country::where('iso_code', 'SA')->first();
        $qa = Country::where('iso_code', 'QA')->first();
        $my = Country::where('iso_code', 'MY')->first();
        $ro = Country::where('iso_code', 'RO')->first();

        // 1. Al Habtoor Engineering LLC (UAE)
        if ($uae) {
            $habtoor = Company::updateOrCreate(
                ['code' => 'CMP-0001'],
                [
                    'name' => 'Al Habtoor Engineering LLC',
                    'country_id' => $uae->id,
                    'city' => 'Dubai',
                    'address' => 'Al Habtoor Business Tower, Dubai Marina, PO Box 320',
                    'registration_number' => 'DXB-CR-89241',
                    'contact_person' => 'Tariq Al-Mansoor',
                    'contact_email' => 'careers@habtoor-engineering.ae',
                    'contact_phone' => '+971 4 399 5555',
                    'website' => 'https://www.habtoor.com',
                    'status' => 'active',
                    'notes' => 'Leading construction conglomerate in the UAE. Excellent on-time payment track record.',
                    'created_by' => $creator?->id,
                ]
            );

            // Demand 1: Dubai Metro Expansion Lot
            $demand1 = Demand::updateOrCreate(
                ['demand_code' => 'DEM-2026-0001'],
                [
                    'company_id' => $habtoor->id,
                    'country_id' => $uae->id,
                    'lot_number' => '294819',
                    'title' => 'Dubai Metro Red Line Expansion Project',
                    'approval_date' => Carbon::now()->subMonths(1),
                    'expiry_date' => Carbon::now()->addMonths(5),
                    'currency' => 'AED',
                    'total_quota' => 65,
                    'status' => 'active',
                    'terms_and_conditions' => '2 years contract, renewable. Overtime as per UAE labour law. Round-trip air ticket provided upon contract completion.',
                    'notes' => 'Priority deployment requested for first batch.',
                    'created_by' => $creator?->id,
                ]
            );

            // Jobs for Demand 1
            $carp = JobCategory::where('code', 'JOB-CARP')->first();
            $stfx = JobCategory::where('code', 'JOB-STFX')->first();
            $scaf = JobCategory::where('code', 'JOB-SCAF')->first();
            $elec = JobCategory::where('code', 'JOB-ELEC')->first();

            if ($carp) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand1->id, 'job_category_id' => $carp->id],
                    [
                        'job_title' => 'Shuttering Carpenter',
                        'quota' => 20,
                        'male_quota' => 20,
                        'female_quota' => 0,
                        'basic_salary' => 1250.00,
                        'currency' => 'AED',
                        'food_allowance' => 'provided',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            if ($stfx) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand1->id, 'job_category_id' => $stfx->id],
                    [
                        'job_title' => 'Steel Fixer',
                        'quota' => 20,
                        'male_quota' => 20,
                        'female_quota' => 0,
                        'basic_salary' => 1250.00,
                        'currency' => 'AED',
                        'food_allowance' => 'provided',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            if ($scaf) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand1->id, 'job_category_id' => $scaf->id],
                    [
                        'job_title' => 'Certified Scaffolder',
                        'quota' => 15,
                        'male_quota' => 15,
                        'female_quota' => 0,
                        'basic_salary' => 1400.00,
                        'currency' => 'AED',
                        'food_allowance' => 'provided',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            if ($elec) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand1->id, 'job_category_id' => $elec->id],
                    [
                        'job_title' => 'Building Electrician',
                        'quota' => 10,
                        'male_quota' => 10,
                        'female_quota' => 0,
                        'basic_salary' => 1600.00,
                        'currency' => 'AED',
                        'food_allowance' => 'provided',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            $demand1->recalculateTotalQuota();
        }

        // 2. Nesma & Partners Contracting (Saudi Arabia)
        if ($sa) {
            $nesma = Company::updateOrCreate(
                ['code' => 'CMP-0002'],
                [
                    'name' => 'Nesma & Partners Contracting Co.',
                    'country_id' => $sa->id,
                    'city' => 'Riyadh',
                    'address' => 'King Fahd Road, Al Olaya District, Riyadh 12214',
                    'registration_number' => 'KSA-CR-1010045231',
                    'contact_person' => 'Eng. Fahad Al-Zahrani',
                    'contact_email' => 'recruitment@nesma.com.sa',
                    'contact_phone' => '+966 11 465 5000',
                    'website' => 'https://www.nesmapartners.com',
                    'status' => 'active',
                    'notes' => 'Major infrastructure projects across NEOM and Riyadh Metro.',
                    'created_by' => $creator?->id,
                ]
            );

            $demand2 = Demand::updateOrCreate(
                ['demand_code' => 'DEM-2026-0002'],
                [
                    'company_id' => $nesma->id,
                    'country_id' => $sa->id,
                    'lot_number' => '301284',
                    'title' => 'NEOM Green Hydrogen Infrastructure Workforce',
                    'approval_date' => Carbon::now()->subWeeks(2),
                    'expiry_date' => Carbon::now()->addMonths(6),
                    'currency' => 'SAR',
                    'total_quota' => 45,
                    'status' => 'active',
                    'terms_and_conditions' => 'Camp accommodation with free mess (food). Medical insurance class A.',
                    'notes' => 'Candidates must pass trade test in Kathmandu.',
                    'created_by' => $creator?->id,
                ]
            );

            $weld = JobCategory::where('code', 'JOB-WELD')->first();
            $hvdrv = JobCategory::where('code', 'JOB-HVDRV')->first();
            $plmb = JobCategory::where('code', 'JOB-PLMB')->first();

            if ($weld) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand2->id, 'job_category_id' => $weld->id],
                    [
                        'job_title' => '6G Pipe Welder',
                        'quota' => 15,
                        'male_quota' => 15,
                        'female_quota' => 0,
                        'basic_salary' => 2200.00,
                        'currency' => 'SAR',
                        'food_allowance' => 'provided',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            if ($hvdrv) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand2->id, 'job_category_id' => $hvdrv->id],
                    [
                        'job_title' => 'Heavy Trailer Driver (GCC License)',
                        'quota' => 20,
                        'male_quota' => 20,
                        'female_quota' => 0,
                        'basic_salary' => 2500.00,
                        'currency' => 'SAR',
                        'food_allowance' => 'provided',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            if ($plmb) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand2->id, 'job_category_id' => $plmb->id],
                    [
                        'job_title' => 'Pipe Fitter & Plumber',
                        'quota' => 10,
                        'male_quota' => 10,
                        'female_quota' => 0,
                        'basic_salary' => 1500.00,
                        'currency' => 'SAR',
                        'food_allowance' => 'provided',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            $demand2->recalculateTotalQuota();
        }

        // 3. Qatar National Facility Management (Qatar)
        if ($qa) {
            $qnfm = Company::updateOrCreate(
                ['code' => 'CMP-0003'],
                [
                    'name' => 'Qatar Facility Services Group WLL',
                    'country_id' => $qa->id,
                    'city' => 'Doha',
                    'address' => 'C-Ring Road, Bin Mahmoud Area, Doha, Qatar',
                    'registration_number' => 'QAT-CR-45912',
                    'contact_person' => 'Rajesh Sharma (HR Operations)',
                    'contact_email' => 'hr@qatarfacility.qa',
                    'contact_phone' => '+974 4432 1100',
                    'website' => 'https://www.qatarfacility.qa',
                    'status' => 'active',
                    'notes' => 'Hospitality, cleaning, and security services provider in Qatar.',
                    'created_by' => $creator?->id,
                ]
            );

            $demand3 = Demand::updateOrCreate(
                ['demand_code' => 'DEM-2026-0003'],
                [
                    'company_id' => $qnfm->id,
                    'country_id' => $qa->id,
                    'lot_number' => '289540',
                    'title' => 'Hamad International Airport Facility Support',
                    'approval_date' => Carbon::now()->subMonths(2),
                    'expiry_date' => Carbon::now()->addMonths(4),
                    'currency' => 'QAR',
                    'total_quota' => 50,
                    'status' => 'active',
                    'terms_and_conditions' => 'Standard Qatar Ministry of Labour contract. 8 hours + overtime.',
                    'notes' => 'English speaking candidates preferred for security and cleaning.',
                    'created_by' => $creator?->id,
                ]
            );

            $sec = JobCategory::where('code', 'JOB-SEC')->first();
            $cln = JobCategory::where('code', 'JOB-CLN')->first();

            if ($sec) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand3->id, 'job_category_id' => $sec->id],
                    [
                        'job_title' => 'Aviation Security Guard',
                        'quota' => 25,
                        'male_quota' => 20,
                        'female_quota' => 5,
                        'basic_salary' => 1500.00,
                        'currency' => 'QAR',
                        'food_allowance' => 'allowance',
                        'food_allowance_amount' => 300.00,
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            if ($cln) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand3->id, 'job_category_id' => $cln->id],
                    [
                        'job_title' => 'Airport Facility Cleaner',
                        'quota' => 25,
                        'male_quota' => 15,
                        'female_quota' => 10,
                        'basic_salary' => 1000.00,
                        'currency' => 'QAR',
                        'food_allowance' => 'allowance',
                        'food_allowance_amount' => 300.00,
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            $demand3->recalculateTotalQuota();
        }

        // 4. Top Glove Corporation (Malaysia)
        if ($my) {
            $topglove = Company::updateOrCreate(
                ['code' => 'CMP-0004'],
                [
                    'name' => 'Top Glove Industrial Berhad',
                    'country_id' => $my->id,
                    'city' => 'Shah Alam',
                    'address' => 'Level 21, Top Glove Tower, 16, Persiaran Setia Dagang, Setia Alam',
                    'registration_number' => 'MYS-ROC-220811',
                    'contact_person' => 'Tan Wei Meng',
                    'contact_email' => 'recruitment@topglove.com.my',
                    'contact_phone' => '+60 3 3369 2222',
                    'website' => 'https://www.topglove.com',
                    'status' => 'active',
                    'notes' => 'Zero recruitment fee policy compliant. Ethical manufacturing employer.',
                    'created_by' => $creator?->id,
                ]
            );

            $demand4 = Demand::updateOrCreate(
                ['demand_code' => 'DEM-2026-0004'],
                [
                    'company_id' => $topglove->id,
                    'country_id' => $my->id,
                    'lot_number' => '310920',
                    'title' => 'Automated Production Line Operators',
                    'approval_date' => Carbon::now()->subDays(10),
                    'expiry_date' => Carbon::now()->addMonths(8),
                    'currency' => 'MYR',
                    'total_quota' => 30,
                    'status' => 'active',
                    'terms_and_conditions' => 'Zero recruitment fee model. Airfare paid by employer. Hostel accommodation provided.',
                    'notes' => 'Must be aged 20-35 with good physical stamina.',
                    'created_by' => $creator?->id,
                ]
            );

            $fact = JobCategory::where('code', 'JOB-FACT')->first();
            if ($fact) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand4->id, 'job_category_id' => $fact->id],
                    [
                        'job_title' => 'Manufacturing Production Operator',
                        'quota' => 30,
                        'male_quota' => 20,
                        'female_quota' => 10,
                        'basic_salary' => 1500.00,
                        'currency' => 'MYR',
                        'food_allowance' => 'self',
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 3,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 6,
                        'status' => 'active',
                    ]
                );
            }

            $demand4->recalculateTotalQuota();
        }

        // 5. Euro Construct SRL (Romania - Europe)
        if ($ro) {
            $euro = Company::updateOrCreate(
                ['code' => 'CMP-0005'],
                [
                    'name' => 'SC Euro Construct International SRL',
                    'country_id' => $ro->id,
                    'city' => 'Bucharest',
                    'address' => 'Bulevardul Dimitrie Pompeiu 9-9A, Sector 2, Bucharest',
                    'registration_number' => 'RO-J40-10921-2018',
                    'contact_person' => 'Alexandru Popescu',
                    'contact_email' => 'hr@euroconstruct.ro',
                    'contact_phone' => '+40 21 310 9800',
                    'website' => 'https://www.euroconstruct.ro',
                    'status' => 'active',
                    'notes' => 'European Union work permit processing with TRC (Temporary Residence Card).',
                    'created_by' => $creator?->id,
                ]
            );

            $demand5 = Demand::updateOrCreate(
                ['demand_code' => 'DEM-2026-0005'],
                [
                    'company_id' => $euro->id,
                    'country_id' => $ro->id,
                    'lot_number' => '315002',
                    'title' => 'Bucharest Commercial Complex MEP & Masonry Project',
                    'approval_date' => Carbon::now()->subMonths(1),
                    'expiry_date' => Carbon::now()->addMonths(5),
                    'currency' => 'RON',
                    'total_quota' => 20,
                    'status' => 'active',
                    'terms_and_conditions' => '2 years contract with TRC renewal. Free shared apartment and food allowance.',
                    'notes' => 'Medical check must include specific European screening.',
                    'created_by' => $creator?->id,
                ]
            );

            $mason = JobCategory::where('code', 'JOB-MASON')->first();
            if ($mason) {
                DemandJob::updateOrCreate(
                    ['demand_id' => $demand5->id, 'job_category_id' => $mason->id],
                    [
                        'job_title' => 'Mason / Tile Layer',
                        'quota' => 20,
                        'male_quota' => 20,
                        'female_quota' => 0,
                        'basic_salary' => 3500.00,
                        'currency' => 'RON',
                        'food_allowance' => 'allowance',
                        'food_allowance_amount' => 600.00,
                        'accommodation' => 'provided',
                        'transportation' => 'provided',
                        'overtime' => 'as_per_law',
                        'contract_years' => 2,
                        'working_hours_per_day' => 8,
                        'working_days_per_week' => 5,
                        'status' => 'active',
                    ]
                );
            }

            $demand5->recalculateTotalQuota();
        }
    }
}
