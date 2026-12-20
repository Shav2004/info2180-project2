<?php
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

require_login(true);

try {
    $stmt = $pdo->query(
        'SELECT id, firstname, lastname
         FROM users
         ORDER BY firstname ASC, lastname ASC'
    );

    echo json_encode([
        'success' => true,
        'users' => $stmt->fetchAll()
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Failed to load users.'
    ]);
}