<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SafetyBackupTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $headUser;

    protected User $receptionist;

    protected User $proUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $this->headUser = User::factory()->create([
            'role' => User::ROLE_HEAD,
            'status' => 'active',
        ]);

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $this->proUser = User::factory()->create([
            'role' => User::ROLE_PRO,
            'status' => 'active',
        ]);
    }

    public function test_audit_log_records_candidate_creation_and_viewable_by_head(): void
    {
        // Receptionist creates a candidate
        $candidateData = [
            'first_name' => 'Dipak',
            'last_name' => 'Thapa',
            'gender' => 'male',
            'passport_number' => 'PASSPORT9999',
            'phone' => '+977-9801234567',
            'experience_type' => 'fresher',
            'medical_status' => 'pending',
            'status' => Candidate::STATUS_REGISTERED,
        ];

        $response = $this->actingAs($this->receptionist)->post(route('candidates.store'), $candidateData);
        $response->assertRedirect();

        $candidate = Candidate::where('passport_number', 'PASSPORT9999')->firstOrFail();

        // Check that AuditLog record exists
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'candidate.created',
            'auditable_type' => Candidate::class,
            'auditable_id' => $candidate->id,
            'user_id' => $this->receptionist->id,
        ]);

        // Head views audit logs
        $logResponse = $this->actingAs($this->headUser)->get(route('safety.audit-logs'));
        $logResponse->assertOk();
        $logResponse->assertSee('Dipak Thapa');
        $logResponse->assertSee('candidate.created');
    }

    public function test_unauthorized_staff_cannot_view_audit_logs(): void
    {
        $response = $this->actingAs($this->receptionist)->get(route('safety.audit-logs'));
        $response->assertForbidden();

        $proResponse = $this->actingAs($this->proUser)->get(route('safety.audit-logs'));
        $proResponse->assertForbidden();
    }

    public function test_audit_log_filter_by_action_and_keyword(): void
    {
        AuditLog::create([
            'user_id' => $this->headUser->id,
            'user_name' => $this->headUser->name,
            'user_role' => $this->headUser->role,
            'action' => 'expense.approved',
            'entity_name' => 'Voucher #EXP-2026-0042',
            'description' => 'Medical fee approval for Gulf intake',
        ]);

        AuditLog::create([
            'user_id' => $this->receptionist->id,
            'user_name' => $this->receptionist->name,
            'user_role' => $this->receptionist->role,
            'action' => 'candidate.created',
            'entity_name' => 'Suman Rai',
            'description' => 'Candidate registered: Suman Rai',
        ]);

        $response = $this->actingAs($this->headUser)->get(route('safety.audit-logs', ['action' => 'expense.approved']));
        $response->assertOk();
        $response->assertSee('Voucher #EXP-2026-0042');
        $response->assertDontSee('Suman Rai');

        $searchResponse = $this->actingAs($this->headUser)->get(route('safety.audit-logs', ['q' => 'Suman']));
        $searchResponse->assertOk();
        $searchResponse->assertSee('Suman Rai');
        $searchResponse->assertDontSee('EXP-2026-0042');
    }

    public function test_soft_deleted_candidate_appears_in_trash_and_can_be_restored(): void
    {
        $candidate = Candidate::factory()->create([
            'first_name' => 'Bishal',
            'middle_name' => null,
            'last_name' => 'Tamang',
            'passport_number' => 'PASSBISHAL1',
        ]);

        // Head deletes candidate
        $deleteResponse = $this->actingAs($this->headUser)->delete(route('candidates.destroy', $candidate));
        $deleteResponse->assertRedirect(route('candidates.index'));

        // Candidate is soft deleted
        $this->assertSoftDeleted('candidates', ['id' => $candidate->id]);

        // Trash bin lists candidate
        $trashResponse = $this->actingAs($this->headUser)->get(route('safety.trash', ['type' => 'candidate']));
        $trashResponse->assertOk();
        $trashResponse->assertSee('Bishal Tamang');
        $trashResponse->assertSee('PASSBISHAL1');

        // Restore candidate
        $restoreResponse = $this->actingAs($this->headUser)->post(route('safety.trash.restore', [
            'type' => 'candidate',
            'id' => $candidate->id,
        ]));
        $restoreResponse->assertRedirect();
        $restoreResponse->assertSessionHas('success');

        $this->assertNotSoftDeleted('candidates', ['id' => $candidate->id]);

        // Audit log for restore exists
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'trash.restored',
            'auditable_type' => Candidate::class,
            'auditable_id' => $candidate->id,
        ]);
    }

    public function test_superuser_can_permanently_purge_trashed_record_but_head_cannot(): void
    {
        $candidate = Candidate::factory()->create([
            'first_name' => 'Ganesh',
            'last_name' => 'Shrestha',
        ]);

        $candidate->delete();
        $this->assertSoftDeleted('candidates', ['id' => $candidate->id]);

        // Head attempts permanent purge
        $headPurge = $this->actingAs($this->headUser)->delete(route('safety.trash.force-delete', [
            'type' => 'candidate',
            'id' => $candidate->id,
        ]));
        $headPurge->assertForbidden();

        // Superuser executes permanent purge
        $superPurge = $this->actingAs($this->superuser)->delete(route('safety.trash.force-delete', [
            'type' => 'candidate',
            'id' => $candidate->id,
        ]));
        $superPurge->assertRedirect();
        $superPurge->assertSessionHas('success');

        // Confirmed fully purged from database
        $this->assertNull(Candidate::withTrashed()->find($candidate->id));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'trash.purged',
        ]);
    }

    public function test_database_backup_command_creates_valid_snapshot_and_audit_record(): void
    {
        $exitCode = Artisan::call('inspire:backup-db', [
            '--description' => 'Automated test suite snapshot',
        ]);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode, "Backup failed with output: {$output}");

        $backupDir = storage_path('app/backups/db');
        $files = glob("{$backupDir}/inspire_db_*.sqlite");
        if (empty($files)) {
            $files = glob("{$backupDir}/inspire_db_*.sql");
        }

        $this->assertNotEmpty($files, 'A database backup file should have been generated.');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'backup.db_created',
        ]);
    }

    public function test_documents_backup_command_creates_valid_zip_archive(): void
    {
        $exitCode = Artisan::call('inspire:backup-docs', [
            '--google-drive' => true,
        ]);

        $this->assertSame(0, $exitCode);

        $docsDir = storage_path('app/backups/docs');
        $files = glob("{$docsDir}/inspire_docs_*.zip");

        $this->assertNotEmpty($files, 'A documents zip archive should have been created.');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'backup.docs_created',
        ]);
    }

    public function test_disaster_recovery_test_restore_verifies_sound_snapshot(): void
    {
        // First ensure a backup exists
        Artisan::call('inspire:backup-db');

        // Test restore
        $exitCode = Artisan::call('inspire:test-restore');
        $this->assertSame(0, $exitCode);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'backup.restore_tested',
        ]);
    }

    public function test_backup_dashboard_controller_and_actions(): void
    {
        // Generate snapshot so list has content
        Artisan::call('inspire:backup-db');

        $response = $this->actingAs($this->headUser)->get(route('safety.backups.index'));
        $response->assertOk();
        $response->assertSee('Disaster Recovery &amp; Backup Center', false);
        $response->assertSee('Database Backup Snapshots');

        // Trigger manual DB backup via post
        $postDb = $this->actingAs($this->headUser)->post(route('safety.backups.database'));
        if ($postDb->getSession()->has('error')) {
            $this->fail('Database backup failed with error: '.$postDb->getSession()->get('error'));
        }
        $postDb->assertRedirect();
        $postDb->assertSessionHas('success');

        // Trigger manual docs backup via post
        $postDocs = $this->actingAs($this->headUser)->post(route('safety.backups.documents'));
        $postDocs->assertRedirect();
        $postDocs->assertSessionHas('success');

        // Find created file for download test
        $backupDir = storage_path('app/backups/db');
        $files = glob("{$backupDir}/inspire_db_*");
        $this->assertNotEmpty($files);
        $filename = basename($files[0]);

        // Download backup file
        $download = $this->actingAs($this->headUser)->get(route('safety.backups.download', [
            'type' => 'db',
            'filename' => $filename,
        ]));
        $download->assertOk();
    }
}
