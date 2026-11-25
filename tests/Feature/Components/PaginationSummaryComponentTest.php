<?php

namespace Tests\Feature\Components;

use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class PaginationSummaryComponentTest extends TestCase
{
    public function test_renders_record_range_summary_for_non_empty_paginator(): void
    {
        $paginator = new LengthAwarePaginator(
            items: collect(range(1, 10)),
            total: 25,
            perPage: 10,
            currentPage: 1,
            options: ['path' => '/candidates']
        );

        $view = $this->blade('<x-ui.pagination-summary :paginator="$paginator" />', compact('paginator'));

        $view->assertSee('Showing');
        $view->assertSee('25');
        $view->assertSee('records');
    }
}
