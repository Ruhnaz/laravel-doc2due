<?php

namespace Tests\Feature;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Tests\TestCase;

class ReminderScheduleTest extends TestCase
{
    public function test_reminders_are_due_for_any_minute_during_the_six_pm_hour(): void
    {
        $reminders = $this->scheduled('reminders:send');
        $plans = $this->scheduled('plans:expire');

        $this->travelTo(now()->setTime(18, 17));

        $this->assertTrue($reminders->isDue($this->app));
        $this->assertTrue($reminders->filtersPass($this->app));
        $this->assertTrue($plans->isDue($this->app));
        $this->assertTrue($plans->filtersPass($this->app));

        $this->travelTo(now()->setTime(18, 0));
        $this->assertTrue($reminders->filtersPass($this->app));

        $this->travelTo(now()->setTime(18, 59));
        $this->assertTrue($reminders->filtersPass($this->app));

        $this->travelTo(now()->setTime(17, 59));
        $this->assertFalse($reminders->filtersPass($this->app));
        $this->assertFalse($plans->filtersPass($this->app));

        $this->travelTo(now()->setTime(19, 0));
        $this->assertFalse($reminders->filtersPass($this->app));
        $this->assertFalse($plans->filtersPass($this->app));
    }

    private function scheduled(string $command): Event
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn (Event $event) => str_contains((string) $event->command, $command));

        $this->assertInstanceOf(Event::class, $event);

        return $event;
    }
}
