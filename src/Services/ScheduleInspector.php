<?php

namespace Morcen\Omni\Services;

use Illuminate\Console\Scheduling\Schedule;

class ScheduleInspector
{
    public function __construct(private readonly Schedule $schedule) {}

    /**
     * @return array{total: int, tasks: list<array{description: string, expression: string, next_run: string}>}
     */
    public function collect(): array
    {
        $events = $this->schedule->events();
        $tasks  = [];

        foreach ($events as $event) {
            try {
                $tasks[] = [
                    'description' => $event->getSummaryForDisplay(),
                    'expression'  => $event->getExpression(),
                    'next_run'    => $event->nextRunDate()->toDateTimeString(),
                ];
            } catch (\Throwable) {
                // Skip events that cannot be introspected.
            }
        }

        return [
            'total' => count($tasks),
            'tasks' => $tasks,
        ];
    }
}
