<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $staff = [
            [
                'name' => 'Super Administrator',
                'email' => 'superuser@erp.local',
                'phone' => '+977-9800000001',
                'role' => User::ROLE_SUPERUSER,
                'status' => 'active',
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Managing Director (Head)',
                'email' => 'head@erp.local',
                'phone' => '+977-9800000002',
                'role' => User::ROLE_HEAD,
                'status' => 'active',
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Reception Officer',
                'email' => 'reception@erp.local',
                'phone' => '+977-9800000003',
                'role' => User::ROLE_RECEPTION,
                'status' => 'active',
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Public Relations Officer (PRO)',
                'email' => 'pro@erp.local',
                'phone' => '+977-9800000004',
                'role' => User::ROLE_PRO,
                'status' => 'active',
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Documentation Specialist',
                'email' => 'documentation@erp.local',
                'phone' => '+977-9800000005',
                'role' => User::ROLE_DOCUMENTATION,
                'status' => 'active',
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Finance & Accounts Officer',
                'email' => 'account@erp.local',
                'phone' => '+977-9800000006',
                'role' => User::ROLE_ACCOUNT,
                'status' => 'active',
                'password' => bcrypt('password123'),
            ],
        ];

        foreach ($staff as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }

        $this->call([
            MasterDataSeeder::class,
            CompanyDemandSeeder::class,
            CandidateSeeder::class,
            CandidateDocumentSeeder::class,
            ProcessingSeeder::class,
            AccountsSeeder::class,
        ]);
    }
}
