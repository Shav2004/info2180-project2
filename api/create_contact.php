<?php
require_once __DIR__ . '/../config/db.php';
/** @var PDO $pdo */
require_login(true);

header('Content-Type: application/json;charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
    exit;
}

$title = trim($_POST["title"]?? "");
$firstname = trim($_POST["firstname"]?? "");
$lastname = trim($_POST["lastname"]?? "");
$email = trim($_POST["email"]?? "");
$telephone = trim($_POST["telephone"]?? "");
$company = trim($_POST["company"]?? "");
$type = trim($_POST["type"]?? "");
$assignedTo = trim($_POST["assigned_to"]?? "");
$createdBy = (int)$_SESSION["user_id"];

$allowedTitles = ["Mr.","Ms.","Mrs","Dr","Prof"];
$allowedTypes =  ["Sales Lead","Support"];
$errors = [];

if(!in_array($title, $allowedTitles, true)) {
    $errors[] = "Please enter a valid title.";
}

if($firstname == "" || mb_strlen($firstname) > 100) {
    $errors[] = "Please enter a valid firstname(Max 100 characters).";
}

if($lastname == "" || mb_strlen($lastname) > 100) {
    $errors[] = "Please enter a valid lastname(Max 100 characters).";
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL || mb_strlen($email) > 150)) {
    $errors[] = "Please enter a valid email address.Max 150 characters.";
}

if($telephone == "" || !preg_match('/^[0-9+\-\s()]{7,50}$/', $telephone)) {
    $errors[] = "Please enter a valid telephone number.";
}

if($company == "" || mb_strlen($company) > 150) {
    $errors[] = "Please enter a valid company.MAx 150 characters.";
}

if(!in_array($type, $allowedTypes, true)) {
    $errors[] = "Contact type must be Sales Lead or Support.";
}

if($assignedTo == "" || ctype_digit($assignedTo)) {
    $errors[] = "Please enter a valid assigned user.";
}

if(!empty($errors)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => $errors]);
    exit;
}

try {
    $userCheck = $pdo->prepare("SELECT id FROM users WHERE id = :id");
    $userCheck->execute([":id" => (int)$assignedTo]);

    if (!$userCheck->fetch()) {
        http_response_code(404);
        echo json_encode(["success" => false, "error" => ["User does not exist."]]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO contacts (title,firstname,lastname,email,telephone,company,
                      type,assigned_to,created_by,created_at,updated_at)
                      VALUES (:title,:firstname,:lastname,:email,:telephone,:company,:type,:assigned_to,
                              :created_by,NOW(),NOW())");

    $stmt ->execute([
        ":title" => $title,
        ":firstname" => $firstname,
        ":lastname" => $lastname,
        ":email" => $email,
        ":telephone" => $telephone,
        ":company" => $company,
        ":type" => $type,
        ":assigned_to" => (int)$assignedTo,
        ":created_by" => $createdBy

    ]);

    echo json_encode([
        "success" => true,
        "message" => "New contact added."
    ]);
}catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "errors" => ["Error while saving contact."]]);
}
