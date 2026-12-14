<?php

namespace Tests\Unit;

use App\Support\PostgresMigrationConnection;
use PHPUnit\Framework\TestCase;

class PostgresMigrationConnectionTest extends TestCase
{
    public function test_owner_connection_preserves_database_and_schema_without_changing_runtime_credentials(): void
    {
        $application = ['driver' => 'pgsql', 'host' => '127.0.0.1', 'port' => '5432',
            'database' => 'technology_gv', 'schema' => 'system', 'username' => 'application', 'password' => 'runtime-secret'];
        $maintenance = PostgresMigrationConnection::configure($application, 'table_owner', 'owner-secret');
        $this->assertSame('table_owner', $maintenance['username']);
        $this->assertSame('owner-secret', $maintenance['password']);
        foreach (['database', 'host', 'port', 'schema', 'driver'] as $key) $this->assertSame($application[$key], $maintenance[$key]);
        $this->assertSame('application', $application['username']);
        $this->assertSame('runtime-secret', $application['password']);
    }

    public function test_database_url_cannot_override_the_maintenance_login_or_change_the_target(): void
    {
        $maintenance = PostgresMigrationConnection::configure([
            'driver' => 'pgsql', 'host' => 'unused', 'database' => 'unused', 'schema' => 'system',
            'url' => 'postgres://runtime:runtime-secret@database.example:5433/actual_database?sslmode=require',
        ], 'table_owner', 'owner-secret');
        $this->assertSame('database.example', $maintenance['host']);
        $this->assertSame(5433, $maintenance['port']);
        $this->assertSame('actual_database', $maintenance['database']);
        $this->assertSame('system', $maintenance['schema']);
        $this->assertSame('require', $maintenance['sslmode']);
        $this->assertSame('table_owner', $maintenance['username']);
        $this->assertSame('owner-secret', $maintenance['password']);
        $this->assertNull($maintenance['url']);
    }

    public function test_missing_owner_credentials_do_not_fall_back_to_runtime_credentials(): void
    {
        $maintenance = PostgresMigrationConnection::configure(['driver' => 'pgsql', 'username' => 'application', 'password' => 'runtime-secret'], null, null);
        $this->assertNull($maintenance['username']);
        $this->assertNull($maintenance['password']);
    }
}
