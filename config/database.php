<?php

function db()
{
    static $connection = null;

    if ($connection === null) {
        $host = 'localhost';
        $user = 'root';
        $password = '';
        $database = 'food_ordering_role3';

        $connection = new mysqli($host, $user, $password, $database);

        if ($connection->connect_error) {
            die('Database connection failed: ' . $connection->connect_error);
        }

        $connection->set_charset('utf8mb4');
    }

    return $connection;
}

