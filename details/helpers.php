<?php
/**
 * Shared helpers for the Contact Details & Notes feature (Liam Elliott).
 *
 * ASSUMPTIONS (adjust here only if the team's conventions differ):
 *  - Database connection comes from config/db.php, which defines a PDO object in $pdo.
 *    If that file is missing, a default local connection is used.
 *  - The logged-in user's id is stored in $_SESSION['user_id'].
 *  - Tables: users(id, firstname, lastname, email, role, created_at)
 *            contacts(id, title, firstname, lastname, email, telephone, company,
 *                     type, assigned_to, created_by, created_at, updated_at)
 *            notes(id, contact_id, comment, created_by, created_at)
 *  - contacts.type is either 'Sales Lead' or 'Support'.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function get_db(): PDO
{
    static $db = null;

    if ($db instanceof PDO) {
        return $db;
    }

    // db.php (Tariq) defines $pdo plus helper functions, so load it once only.
    global $pdo;

    $configFile = __DIR__ . '/../config/db.php';

    if (file_exists($configFile)) {
        require_once $configFile;
    }

    if (isset($pdo) && $pdo instanceof PDO) {
        $db = $pdo;
    } else {
        $db = new PDO(
            'mysql:host=localhost;dbname=dolphin_crm;charset=utf8mb4',
            'root',
            ''
        );
    }

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $db;
}

function current_user_id(): ?int
{
    $id = $_SESSION['user_id'] ?? $_SESSION['id'] ?? null;
    return $id === null ? null : (int) $id;
}

/** Escape a value for safe HTML output. */
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_date(?string $value, bool $withTime = false): string
{
    if (!$value) {
        return '—';
    }
    $ts = strtotime($value);
    return $withTime ? date('F j, Y \a\t g:ia', $ts) : date('F j, Y', $ts);
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/** For JSON endpoints: require POST and a logged-in user. Returns the user id. */
function require_post_login(): int
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(['success' => false, 'message' => 'Invalid request method.'], 405);
    }

    $userId = current_user_id();

    if ($userId === null) {
        json_response(['success' => false, 'message' => 'You must be logged in.'], 401);
    }

    return $userId;
}

/** Fetch a contact with creator and assigned-user names, or null. */
function fetch_contact(PDO $db, int $id): ?array
{
    $stmt = $db->prepare(
        "SELECT c.*,
                CONCAT(cb.firstname, ' ', cb.lastname) AS creator_name,
                CONCAT(au.firstname, ' ', au.lastname) AS assigned_name
           FROM contacts c
           LEFT JOIN users cb ON cb.id = c.created_by
           LEFT JOIN users au ON au.id = c.assigned_to
          WHERE c.id = ?"
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    return $row ?: null;
}
