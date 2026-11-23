<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class EmptyStateComponentTest extends TestCase
{
    public function test_renders_empty_state_copy_and_cta(): void
    {
        $view = $this->blade(<<<'BLADE'
            <x-ui.empty-state title="No candidates yet" description="Register a candidate to begin intake.">
                <a href="#">Add Candidate</a>
            </x-ui.empty-state>
        BLADE);

        $view->assertSee('No candidates yet');
        $view->assertSee('Register a candidate to begin intake.');
        $view->assertSee('Add Candidate');
    }
}
