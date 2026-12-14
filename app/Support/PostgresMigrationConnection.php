<?php

namespace App\Support;

use Illuminate\Database\ConfigurationUrlParser;

class PostgresMigrationConnection
{
    public static function configure(array $application, ?string $username, ?string $password): array
    {
        // Resolve DATABASE_URL first so maintenance targets the application's
        // database/schema, without letting that URL override the owner's login.
        $connection = (new ConfigurationUrlParser)->parseConfiguration($application);
        return array_replace($connection, [
            'url' => null,
            'username' => $username,
            'password' => $password,
        ]);
    }
}
