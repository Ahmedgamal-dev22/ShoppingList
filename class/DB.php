<?php

namespace App;

use mysqli;

class DB
{
    private string $hostname = 'localhost';
    private string $username = 'root';
    private string $databaseName = 'shopping_db';
    private string $password = '';
    public mysqli $connection;

    public function __construct()
    {
        $this->connection = new mysqli(
            $this->hostname,
            $this->username,
            $this->password,
            $this->databaseName
        );
    }
}
