<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            ['name' => 'Other Document', 'code' => 'other'],
            ['name' => 'Complete Master Dossier', 'code' => 'complete_dossier'],
        ] as $type) {
            DB::table('document_types')->updateOrInsert(
                ['code' => $type['code']],
                [
                    'name' => $type['name'],
                    'is_required' => false,
                    'has_expiry' => false,
                    'max_file_size_mb' => 15,
                    'allowed_extensions' => $type['code'] === 'other' ? 'pdf,jpg,jpeg,png,webp' : 'pdf',
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('document_types')
            ->whereIn('code', ['other', 'complete_dossier'])
            ->whereNotIn('id', DB::table('candidate_documents')->select('document_type_id'))
            ->delete();
    }
};
