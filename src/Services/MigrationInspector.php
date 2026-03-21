<?php

namespace Morcen\Omni\Services;

use Illuminate\Database\Migrations\Migrator;

class MigrationInspector
{
    public function __construct(private readonly Migrator $migrator) {}

    /**
     * @return array{repository_exists: bool, total: int, ran: int, pending: int}
     */
    public function collect(): array
    {
        try {
            $repositoryExists = $this->migrator->repositoryExists();
        } catch (\Throwable) {
            return ['repository_exists' => false, 'total' => 0, 'ran' => 0, 'pending' => 0];
        }

        $paths = array_merge(
            $this->migrator->paths(),
            [database_path('migrations')]
        );

        $files = $this->migrator->getMigrationFiles($paths);
        $total = count($files);

        if (! $repositoryExists) {
            return ['repository_exists' => false, 'total' => $total, 'ran' => 0, 'pending' => $total];
        }

        try {
            $ran = count($this->migrator->getRepository()->getRan());
        } catch (\Throwable) {
            $ran = 0;
        }

        return [
            'repository_exists' => true,
            'total'             => $total,
            'ran'               => $ran,
            'pending'           => max(0, $total - $ran),
        ];
    }
}
