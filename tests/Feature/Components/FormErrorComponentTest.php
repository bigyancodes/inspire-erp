<?php

namespace Tests\Feature\Components;

use Tests\TestCase;

class FormErrorComponentTest extends TestCase
{
    public function test_renders_field_validation_error_when_present(): void
    {
        $view = $this->withViewErrors(['passport_number' => 'Duplicate passport number detected.'])
            ->blade('<x-ui.form-error field="passport_number" />');

        $view->assertSee('Duplicate passport number detected.');
        $view->assertSee('role="alert"', false);
    }

    public function test_renders_nothing_when_field_has_no_errors(): void
    {
        $view = $this->withViewErrors([])
            ->blade('<x-ui.form-error field="passport_number" />');

        $view->assertDontSee('role="alert"', false);
    }
}
