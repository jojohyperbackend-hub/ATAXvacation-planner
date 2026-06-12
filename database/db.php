<?php

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'vacation_planner');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Koneksi database gagal: ' . $e->getMessage()]);
            exit;
        }

        initDB($pdo);
    }

    return $pdo;
}

function initDB(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS trips (
            id           INT             NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name         VARCHAR(100)    NOT NULL,
            destination  VARCHAR(100)    NOT NULL,
            start_date   DATE            NOT NULL,
            end_date     DATE            NOT NULL,
            budget_total DECIMAL(15, 2)  NOT NULL DEFAULT 0,
            persons      INT             NOT NULL DEFAULT 1,
            itinerary    JSON,
            expenses     JSON,
            created_at   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
}