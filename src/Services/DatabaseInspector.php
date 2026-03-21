<?php

namespace Morcen\Omni\Services;

use Illuminate\Database\DatabaseManager;
use Illuminate\Support\Facades\Schema;

class DatabaseInspector
{
    public function __construct(private readonly DatabaseManager $db) {}

    /**
     * @return array{available: bool, driver: string, database: string, table_count: int}
     */
    public function collect(): array
    {
        try {
            $connection = $this->db->connection();
            $driver     = $connection->getDriverName();
            $database   = $connection->getDatabaseName();
            $tables     = count(Schema::getTables());

            return [
                'available'   => true,
                'driver'      => $driver,
                'database'    => $database,
                'table_count' => $tables,
            ];
        } catch (\Throwable) {
            return [
                'available'   => false,
                'driver'      => '—',
                'database'    => '—',
                'table_count' => 0,
            ];
        }
    }
}
