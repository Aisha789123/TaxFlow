<?php

namespace Tests\Feature;

use App\Models\ToeslagApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToeslagApplicationModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_states_use_existing_statuses(): void
    {
        $this->assertSame('in_behandeling', ToeslagApplication::factory()->pending()->create()->status);
        $this->assertSame('goedgekeurd', ToeslagApplication::factory()->approved()->create()->status);
        $this->assertSame('afgewezen', ToeslagApplication::factory()->rejected()->create()->status);
        $this->assertSame('ingetrokken', ToeslagApplication::factory()->withdrawn()->create()->status);
    }

    public function test_approve_sets_status_and_review_date(): void
    {
        $this->freezeSecond();
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $aanvraag->approve();

        $aanvraag->refresh();
        $this->assertSame('goedgekeurd', $aanvraag->status);
        $this->assertNull($aanvraag->admin_notitie);
        $this->assertTrue($aanvraag->beoordeeld_op->equalTo(now()));
    }

    public function test_approve_can_store_an_optional_note(): void
    {
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $aanvraag->approve('Alles is in orde.');

        $this->assertSame('Alles is in orde.', $aanvraag->fresh()->admin_notitie);
    }

    public function test_reject_sets_status_note_and_review_date(): void
    {
        $this->freezeSecond();
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $aanvraag->reject('Uw inkomen is te hoog.');

        $aanvraag->refresh();
        $this->assertSame('afgewezen', $aanvraag->status);
        $this->assertSame('Uw inkomen is te hoog.', $aanvraag->admin_notitie);
        $this->assertTrue($aanvraag->beoordeeld_op->equalTo(now()));
    }
}
