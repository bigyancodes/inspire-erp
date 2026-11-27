<?php

namespace Tests\Feature\EdgeCases;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentVerificationQueueRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_documentation_head_and_superuser_can_access_verification_queue(): void
    {
        $docs = User::factory()->documentation()->create();
        $head = User::factory()->head()->create();
        $reception = User::factory()->reception()->create();
        $pro = User::factory()->pro()->create();
        $account = User::factory()->account()->create();

        $this->actingAs($docs)->get(route('documents.queue'))->assertOk();
        $this->actingAs($head)->get(route('documents.queue'))->assertOk();
        $this->actingAs($reception)->get(route('documents.queue'))->assertForbidden();
        $this->actingAs($pro)->get(route('documents.queue'))->assertForbidden();
        $this->actingAs($account)->get(route('documents.queue'))->assertForbidden();
    }
}
