<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class SectionHeadingComponentTest extends TestCase
{
    public function test_renders_heading_description_and_action_slot(): void
    {
        $view = $this->blade(<<<'BLADE'
            <x-ui.section-heading title="Passport Custody" description="Chain of custody logs">
                <button type="button">Log Movement</button>
            </x-ui.section-heading>
        BLADE);

        $view->assertSee('Passport Custody');
        $view->assertSee('Chain of custody logs');
        $view->assertSee('Log Movement');
    }
}
