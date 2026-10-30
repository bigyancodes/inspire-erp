<?php

namespace Tests\Unit\Models;

use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_formatted_label_and_active_helpers(): void
    {
        $active = Country::factory()->create([
            'name' => 'United Arab Emirates',
            'iso_code' => 'AE',
            'status' => 'active',
        ]);

        $inactive = Country::factory()->create([
            'name' => 'Archived Nation',
            'iso_code' => 'AN',
            'status' => 'inactive',
        ]);

        $this->assertTrue($active->isActive());
        $this->assertFalse($inactive->isActive());
        $this->assertSame('United Arab Emirates (AE)', $active->formattedLabel());
    }

    public function test_active_and_search_scopes(): void
    {
        Country::factory()->create(['name' => 'Qatar', 'iso_code' => 'QA', 'currency_code' => 'QAR', 'status' => 'active']);
        Country::factory()->create(['name' => 'Inactive Land', 'iso_code' => 'IL', 'currency_code' => 'USD', 'status' => 'inactive']);

        $this->assertSame(1, Country::active()->count());
        $this->assertSame(1, Country::search('QAR')->count());
        $this->assertSame(2, Country::search(null)->count());
    }
}
