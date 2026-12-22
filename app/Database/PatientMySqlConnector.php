<?php

namespace App\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use PDOException;

/**
 * The host allows about 20 new database connections per second and refuses the rest with "Operation not permitted".
 * A burst (Google checking the ads, for example) then got HTTP 500. Waiting a moment and trying again gets through.
 */
class PatientMySqlConnector extends MySqlConnector
{
    private const TRIES = 8;

    protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options)
    {
        for ($try = 1; ; $try++) {
            try {
                return parent::createPdoConnection($dsn, $username, $password, $options);
            } catch (PDOException $e) {
                if ($try >= self::TRIES || ! str_contains($e->getMessage(), 'Operation not permitted')) {
                    throw $e;
                }
                usleep(random_int(200, 700) * 1000);
            }
        }
    }
}
