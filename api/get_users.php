<?php
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

require_admin(true);

try {
    $stmt = $pdo->query(
        'SELECT id, firstname, lastname, email, role, created_at
         FROM users
         ORDER BY created_at DESC'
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