<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class FormLabelComponentTest extends TestCase
{
    public function test_renders_for_attribute_and_required_asterisk(): void
    {
        $view = $this->blade('<x-ui.form-label for="passport_number" value="Passport Number" :required="true" />');

        $view->assertSee('for="passport_number"', false);
        $view->assertSee('Passport Number');
        $view->assertSee('*');
    }
}
