<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class ProgressBarComponentTest extends TestCase
{
    public function test_clamps_percentage_and_renders_accessible_progressbar(): void
    {
        $view = $this->blade('<x-ui.progress-bar :percent="140" label="Dossier Compliance" color="emerald" />');

        $view->assertSee('Dossier Compliance');
        $view->assertSee('100%');
        $view->assertSee('role="progressbar"', false);
        $view->assertSee('aria-valuenow="100"', false);
        $view->assertSee('bg-emerald-500', false);
    }
}
