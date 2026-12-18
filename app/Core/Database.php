<?php

function query(PDO $db, string $sql, array $params = []): PDOStatement
{
    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function database(): PDO
{
    $host = getenv('PHUCTECH_DB_HOST') ?: '127.0.0.1';
    $port = getenv('PHUCTECH_DB_PORT') ?: '3306';
    $name = getenv('PHUCTECH_DB_NAME') ?: 'phuctech';
    $user = getenv('PHUCTECH_DB_USER') ?: 'root';
    $password = getenv('PHUCTECH_DB_PASSWORD');
    return new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $password === false ? '' : $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
