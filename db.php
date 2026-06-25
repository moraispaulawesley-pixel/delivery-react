<?php
declare(strict_types=1);

$DB_HOST = '127.0.0.1';
$DB_NAME = 'barbearia_agendamento';
$DB_USER = 'phpmyadmin';
$DB_PASS = '200808';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed',
        'details' => $exception->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
