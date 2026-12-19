<?php
// Assigns a contact to the logged-in user. Returns JSON.

require_once __DIR__ . '/helpers.php';

$userId = require_post_login();
$contactId = filter_input(INPUT_POST, 'contact_id', FILTER_VALIDATE_INT);

if (!$contactId) {
    json_response(['success' => false, 'message' => 'Invalid contact.'], 400);
}

try {
    $db = get_db();

    if (!fetch_contact($db, $contactId)) {
        json_response(['success' => false, 'message' => 'Contact not found.'], 404);
    }

    $stmt = $db->prepare('UPDATE contacts SET assigned_to = ?, updated_at = NOW() WHERE id = ?');
    $stmt->execute([$userId, $contactId]);

    $contact = fetch_contact($db, $contactId);

    json_response([
        'success'       => true,
        'message'       => 'Contact assigned to you.',
        'assigned_name' => $contact['assigned_name'],
        'updated_at'    => format_date($contact['updated_at'], true),
    ]);
} catch (PDOException $e) {
    json_response(['success' => false, 'message' => 'Unable to assign the contact.'], 500);
}
