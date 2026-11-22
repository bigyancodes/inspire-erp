<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class StatCardComponentTest extends TestCase
{
    public function test_renders_kpi_label_value_subtitle_and_accent(): void
    {
        $view = $this->blade('<x-ui.stat-card label="Active Candidates" value="142" subtitle="+12 this month" accent="emerald" />');

        $view->assertSee('Active Candidates');
        $view->assertSee('142');
        $view->assertSee('+12 this month');
        $view->assertSee('border-l-emerald-500', false);
    }
}
