<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class InfoRowComponentTest extends TestCase
{
    public function test_renders_label_value_and_fallback_when_empty(): void
    {
        $filled = $this->blade('<x-ui.info-row label="Passport" value="PA1234567" />');
        $filled->assertSee('Passport');
        $filled->assertSee('PA1234567');

        $empty = $this->blade('<x-ui.info-row label="Alt Phone" :value="null" fallback="Not provided" />');
        $empty->assertSee('Not provided');
    }
}
