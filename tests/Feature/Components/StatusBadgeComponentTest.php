<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class StatusBadgeComponentTest extends TestCase
{
    public function test_renders_variant_styling_and_label(): void
    {
        $view = $this->blade('<x-ui.status-badge variant="success" label="Verified" />');

        $view->assertSee('Verified');
        $view->assertSee('bg-emerald-50', false);
    }

    public function test_renders_slot_content_with_default_variant(): void
    {
        $view = $this->blade('<x-ui.status-badge>Registered</x-ui.status-badge>');

        $view->assertSee('Registered');
        $view->assertSee('bg-slate-100', false);
    }
}
