<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataValidationEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_data_forms_reject_duplicate_iso_codes_and_out_of_range_file_sizes(): void
    {
        $superuser = User::factory()->superuser()->create();
        Country::factory()->create(['name' => 'Kuwait', 'iso_code' => 'KW']);

        $this->actingAs($superuser)
            ->post(route('superuser.countries.store'), [
                'name' => 'Kuwait Duplicate',
                'iso_code' => 'KW',
                'currency_code' => 'KWD',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('iso_code');

        $this->actingAs($superuser)
            ->post(route('superuser.document-types.store'), [
                'name' => 'Oversized Doc',
                'code' => 'oversized_doc',
                'max_file_size_mb' => 999,
                'allowed_extensions' => 'pdf',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('max_file_size_mb');
    }
}
