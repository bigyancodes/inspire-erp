<?php

namespace Tests\Unit\Models;

use App\Models\DocumentType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentTypeModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_extension_parsing_and_max_file_size_kb(): void
    {
        $docType = DocumentType::factory()->create([
            'allowed_extensions' => 'PDF, jpg , PNG',
            'max_file_size_mb' => 8,
            'is_required' => true,
            'has_expiry' => true,
            'status' => 'active',
        ]);

        $this->assertSame(['pdf', 'jpg', 'png'], $docType->allowedExtensionList());
        $this->assertSame(8192, $docType->maxFileSizeKb());
    }

    public function test_required_and_with_expiry_scopes(): void
    {
        $initialRequired = DocumentType::required()->count();
        $initialExpiry = DocumentType::withExpiry()->count();
        $initialActive = DocumentType::active()->count();

        DocumentType::factory()->create(['is_required' => true, 'has_expiry' => true, 'status' => 'active']);
        DocumentType::factory()->create(['is_required' => false, 'has_expiry' => false, 'status' => 'inactive']);

        $this->assertSame($initialRequired + 1, DocumentType::required()->count());
        $this->assertSame($initialExpiry + 1, DocumentType::withExpiry()->count());
        $this->assertSame($initialActive + 1, DocumentType::active()->count());
    }
}
