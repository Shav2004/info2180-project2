<?php
require_once __DIR__ . '/../config/db.php';
/** @var PDO $pdo */
require_login(true);

header('Content-Type: application/json; charset=utf-8');

$filter = $_GET["filter"] ?? 'all';
$user_id = (int)$_SESSION["user_id"];

$sql = "SELECT id, title, firstname, lastname, email, company, type FROM contacts";
$params = [];

switch ($filter) {
    case 'sales':
        $sql .= ' WHERE type = :type';
        $params[':type'] = 'Sales Lead';
        break;
    case "support":
        $sql .= ' WHERE type = :type';
        $params[':type'] = 'Support';
        break;
    case "assigned":
        $sql .= ' WHERE assigned_to = :user_id';
        $params[':user_id'] = $user_id;
        break;
    case "all":
    default:
        break;
}

$sql .= ' ORDER BY created_at DESC';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $contacts = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "contacts" => $contacts
    ]);
    }catch (PDOException $e) {
       http_response_code(500);
       echo json_encode(["success " => false, "error" => "Failed to load contacts."]);

}
