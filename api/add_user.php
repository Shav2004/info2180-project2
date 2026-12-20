<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

require_admin(true);

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$first = trim($input['firstname'] ?? '');
$last  = trim($input['lastname'] ?? '');
$email = trim($input['email'] ?? '');
$pass  = $input['password'] ?? '';
$role  = $input['role'] ?? '';

if ($first === '' || $last === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Please enter a valid first name, last name and email.']);
    exit;
}
if (!in_array($role, ['Admin', 'Member'], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid role.']);
    exit;
}
// Use the exact password rule from your assignment brief
if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/', $pass)) {
    http_response_code(400);
    echo json_encode(['error' => 'Password needs 8+ characters with an uppercase letter, a lowercase letter and a number.']);
    exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare(
        'INSERT INTO users (firstname, lastname, email, password, role, created_at)
         VALUES (?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([$first, $last, $email, $hash, $role]);
    echo json_encode(['message' => 'User created successfully.']);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        http_response_code(400);
        echo json_encode(['error' => 'That email is already registered.']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Could not create the user.']);
    }
}