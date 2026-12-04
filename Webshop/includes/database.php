<?php
$host = getenv('DB_HOST') ?: 'mysql_db';
$database = getenv('DB_NAME') ?: 'modelautoshop';
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

if ($username === false || $password === false) {
    throw new RuntimeException('Set the DB_USER and DB_PASSWORD environment variables for the PHP container.');
}

$dsn = 'mysql:host=' . $host . ';dbname=' . $database . ';charset=utf8mb4';

return new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
