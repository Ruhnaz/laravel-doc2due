<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\ReminderLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_drops_a_document_after_its_expiry_date_changes(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['company_id' => $admin->company_id]);
        $oldExpiry = now()->subDay()->toDateString();
        $document = Document::factory()->create([
            'company_id' => $admin->company_id,
            'category_id' => $category->id,
            'title' => 'Adhar card-1',
            'expiry_date' => $oldExpiry,
        ]);
        $current = Document::factory()->create([
            'company_id' => $admin->company_id,
            'category_id' => $category->id,
            'title' => 'Pan card',
            'expiry_date' => $oldExpiry,
        ]);

        ReminderLog::query()->create([
            'document_id' => $document->id,
            'days_before' => 0,
            'expires_on' => $oldExpiry,
            'sent_at' => now()->subHour(),
        ]);
        ReminderLog::query()->create([
            'document_id' => $current->id,
            'days_before' => 0,
            'expires_on' => $oldExpiry,
            'sent_at' => now(),
        ]);

        $before = $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->viewData('alerts');

        $this->assertTrue($before->contains(fn (ReminderLog $log) => $log->document->title === 'Adhar card-1'));

        $document->update(['expiry_date' => now()->addYear()->toDateString()]);

        $alerts = $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('alerts')
            ->viewData('alerts');

        $this->assertFalse($alerts->contains(fn (ReminderLog $log) => $log->document->title === 'Adhar card-1'));
        $this->assertTrue($alerts->contains(fn (ReminderLog $log) => $log->document->title === 'Pan card'));
    }
}
