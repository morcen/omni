<?php

namespace Morcen\Omni\Services;

use Illuminate\Contracts\Events\Dispatcher;

class EventInspector
{
    public function __construct(private readonly Dispatcher $dispatcher) {}

    /**
     * @return array{event_count: int, listener_count: int, events: list<array{event: string, listener_count: int}>}
     */
    public function collect(): array
    {
        $raw    = $this->dispatcher->getRawListeners();
        $events = [];

        foreach ($raw as $event => $listeners) {
            $events[] = [
                'event'          => $this->shortName($event),
                'listener_count' => count($listeners),
            ];
        }

        usort($events, fn ($a, $b) => $b['listener_count'] <=> $a['listener_count']);

        return [
            'event_count'    => count($raw),
            'listener_count' => (int) array_sum(array_column($events, 'listener_count')),
            'events'         => $events,
        ];
    }

    private function shortName(string $fqcn): string
    {
        return class_exists($fqcn)
            ? (new \ReflectionClass($fqcn))->getShortName()
            : $fqcn;
    }
}
