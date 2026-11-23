<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class CardComponentTest extends TestCase
{
    public function test_renders_card_with_header_body_and_footer(): void
    {
        $view = $this->blade(<<<'BLADE'
            <x-ui.card title="Passport Vault" subtitle="Verified scans">
                <p>Document List</p>
                <x-slot:footer>Updated today</x-slot:footer>
            </x-ui.card>
        BLADE);

        $view->assertSee('Passport Vault');
        $view->assertSee('Verified scans');
        $view->assertSee('Document List');
        $view->assertSee('Updated today');
    }
}
