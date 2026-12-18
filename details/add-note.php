<?php
// Adds a note to a contact and bumps the contact's updated_at. Returns JSON.

require_once __DIR__ . '/helpers.php';

$userId = require_post_login();

$contactId = filter_input(INPUT_POST, 'contact_id', FILTER_VALIDATE_INT);
$comment = trim($_POST['comment'] ?? '');

if (!$contactId) {
    json_response(['success' => false, 'message' => 'Invalid contact.'], 400);
}

if ($comment === '') {
    json_response(['success' => false, 'message' => 'Please enter a note.'], 422);
}

if (mb_strlen($comment) > 5000) {
    json_response(['success' => false, 'message' => 'Notes cannot exceed 5000 characters.'], 422);
}

try {
    $db = get_db();

    if (!fetch_contact($db, $contactId)) {
        json_response(['success' => false, 'message' => 'Contact not found.'], 404);
    }

    $db->beginTransaction();

    $insert = $db->prepare(
        'INSERT INTO notes (contact_id, comment, created_by, created_at) VALUES (?, ?, ?, NOW())'
    );
    $insert->execute([$contactId, $comment, $userId]);
    $noteId = (int) $db->lastInsertId();

    $touch = $db->prepare('UPDATE contacts SET updated_at = NOW() WHERE id = ?');
    $touch->execute([$contactId]);

    $db->commit();

    $stmt = $db->prepare(
        "SELECT n.comment, n.created_at, CONCAT(u.firstname, ' ', u.lastname) AS author
           FROM notes n LEFT JOIN users u ON u.id = n.created_by
          WHERE n.id = ?"
    );
    $stmt->execute([$noteId]);
    $note = $stmt->fetch();
    $contact = fetch_contact($db, $contactId);

    json_response([
        'success'            => true,
        'message'            => 'Note added.',
        'note'               => [
            'author'  => $note['author'] ?? 'Unknown',
            'comment' => $note['comment'],
            'date'    => format_date($note['created_at'], true),
        ],
        'contact_updated_at' => format_date($contact['updated_at'], true),
    ]);
} catch (PDOException $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    json_response(['success' => false, 'message' => 'Unable to save the note.'], 500);
}
