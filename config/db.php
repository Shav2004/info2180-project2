<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$dbname = 'dolphin_crm';
$username = 'root';
$password = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function require_login(bool $json = false): void {
    if (!is_logged_in()) {
        if ($json) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Unauthorized. Please log in.']);
            exit;
        }
        header('Location: login.php');
        exit;
    }
}

function require_admin(bool $json = false): void {
    require_login($json);
    if (($_SESSION['user_role'] ?? '') !== 'Admin') {
        if ($json) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Forbidden. Admin privileges required.']);
            exit;
        }
        header('Location: index.php');
        exit;
    }
}