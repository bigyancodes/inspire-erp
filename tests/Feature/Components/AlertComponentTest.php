<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class AlertComponentTest extends TestCase
{
    public function test_renders_accessible_alert_banner_with_role(): void
    {
        $view = $this->blade('<x-ui.alert type="danger" title="Validation Failed">Please check passport number.</x-ui.alert>');

        $view->assertSee('role="alert"', false);
        $view->assertSee('Validation Failed');
        $view->assertSee('Please check passport number.');
        $view->assertSee('bg-rose-50', false);
    }
}
