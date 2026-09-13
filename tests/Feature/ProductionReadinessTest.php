<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that production Vite assets manifest exists with compiled CSS and JS entries.
     */
    public function test_production_vite_assets_manifest_exists_and_contains_entries(): void
    {
        $manifestPath = public_path('build/manifest.json');

        $this->assertTrue(File::exists($manifestPath), 'Vite manifest.json should exist in public/build/');

        $manifest = json_decode(File::get($manifestPath), true);

        $this->assertIsArray($manifest);
        $this->assertArrayHasKey('resources/css/app.css', $manifest);
        $this->assertArrayHasKey('resources/js/app.js', $manifest);
    }

    /**
     * Test that guest users are blocked from all primary ERP modules and redirected to login.
     */
    public function test_unauthenticated_requests_to_erp_modules_redirect_to_login(): void
    {
        $protectedRoutes = [
            '/candidates',
            '/processing',
            '/accounts/payments',
            '/accounts/expenses',
            '/reports',
            '/safety/audit-logs',
            '/safety/backups',
            '/safety/trash',
        ];

        foreach ($protectedRoutes as $route) {
            $response = $this->get($route);
            $response->assertRedirect('/login');
        }
    }

    /**
     * Test candidate search by phone using the indexed column.
     */
    public function test_candidate_phone_search_works_with_database_index(): void
    {
        $reception = User::factory()->create(['role' => User::ROLE_RECEPTION]);

        $candA = Candidate::factory()->create([
            'phone' => '+977-9841999888',
            'first_name' => 'Dipendra',
            'last_name' => 'Shah',
            'created_by' => $reception->id,
        ]);

        $candB = Candidate::factory()->create([
            'phone' => '+977-9801222333',
            'first_name' => 'Suman',
            'last_name' => 'Giri',
            'created_by' => $reception->id,
        ]);

        $results = Candidate::filter(['q' => '9841999888'])->get();

        $this->assertTrue($results->contains($candA));
        $this->assertFalse($results->contains($candB));
    }

    /**
     * Test full database seeding runs cleanly and populates all core roles and entities.
     */
    public function test_database_seeder_completes_successfully_and_populates_all_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Verify all 6 staff roles are active
        $roles = [
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_RECEPTION,
            User::ROLE_PRO,
            User::ROLE_DOCUMENTATION,
            User::ROLE_ACCOUNT,
        ];

        foreach ($roles as $role) {
            $this->assertDatabaseHas('users', [
                'role' => $role,
                'status' => 'active',
            ]);
        }

        // Verify master data and business records seeded
        $this->assertGreaterThan(0, Country::count());
        $this->assertGreaterThan(0, Company::count());
        $this->assertGreaterThan(0, Demand::count());
        $this->assertGreaterThan(0, Candidate::count());
        $this->assertGreaterThan(0, CandidatePayment::count());
        $this->assertGreaterThan(0, Expense::count());
    }

    /**
     * Test scheduled backup commands run successfully.
     */
    public function test_scheduled_backup_commands_can_be_executed(): void
    {
        $dbBackupStatus = Artisan::call('inspire:backup-db', [
            '--description' => 'Test Scheduled Run',
        ]);
        $this->assertSame(0, $dbBackupStatus);

        $restoreStatus = Artisan::call('inspire:test-restore');
        $this->assertSame(0, $restoreStatus);
    }

    /**
     * Test all 6 roles can successfully access the dashboard without any relation or render exceptions.
     */
    public function test_all_six_role_dashboards_render_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);

        $roles = [
            User::ROLE_SUPERUSER,
            User::ROLE_HEAD,
            User::ROLE_RECEPTION,
            User::ROLE_PRO,
            User::ROLE_DOCUMENTATION,
            User::ROLE_ACCOUNT,
        ];

        foreach ($roles as $role) {
            $user = User::where('role', $role)->firstOrFail();
            $response = $this->actingAs($user)->get('/dashboard');
            $response->assertOk();
        }
    }
}
