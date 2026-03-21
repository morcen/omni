<?php

namespace Morcen\Omni\Services;

class DriverInspector
{
    /**
     * @return array{database: string, cache: string, queue: string, mail: string, session: string, log: string, broadcasting: string|null}
     */
    public function collect(): array
    {
        return [
            'database'     => config('database.default', '—'),
            'cache'        => config('cache.default', '—'),
            'queue'        => config('queue.default', '—'),
            'mail'         => config('mail.default', '—'),
            'session'      => config('session.driver', '—'),
            'log'          => config('logging.default', '—'),
            'broadcasting' => config('broadcasting.default') ?: null,
        ];
    }
}
