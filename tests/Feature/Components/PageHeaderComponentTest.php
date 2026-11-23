<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class PageHeaderComponentTest extends TestCase
{
    public function test_renders_title_eyebrow_subtitle_and_actions_slot(): void
    {
        $view = $this->blade(<<<'BLADE'
            <x-ui.page-header eyebrow="Recruitment" title="Demand Lots" subtitle="Manage overseas employer allocations">
                <x-slot:actions>
                    <a href="#">New Demand</a>
                </x-slot:actions>
            </x-ui.page-header>
        BLADE);

        $view->assertSee('Recruitment');
        $view->assertSee('Demand Lots');
        $view->assertSee('Manage overseas employer allocations');
        $view->assertSee('New Demand');
    }
}
