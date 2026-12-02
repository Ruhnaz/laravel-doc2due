<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    public function test_legal_pages_are_public_and_show_their_headings(): void
    {
        $this->get(route('terms'))
            ->assertOk()
            ->assertSee('Terms & Conditions');

        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Privacy Policy');

        $this->get(route('refund-policy'))
            ->assertOk()
            ->assertSee('Refund & Cancellation Policy');
    }
}
