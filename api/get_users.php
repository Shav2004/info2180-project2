<?php
require_once __DIR__ . '/../config/db.php';
/** @var PDO $pdo */
require_login(true);

header('Content-Type: application/json; charset=utf-8');

 try{
    $stmt = $pdo->query("SELECT id,firstname,lastname FROM users ORDER BY firstname ASC, lastname ASC ");
    $users = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "users" => $users
    ]);
 }catch(PDOException $e){
     http_response_code(500);
     echo json_encode(["success" => false, "error" => "Failed to load users."]);

}