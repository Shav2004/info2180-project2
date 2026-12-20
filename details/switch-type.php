<?php
// Switches a contact between 'Sales Lead' and 'Support'. Returns JSON.

require_once __DIR__ . '/helpers.php';

require_post_login();
$contactId = filter_input(INPUT_POST, 'contact_id', FILTER_VALIDATE_INT);

if (!$contactId) {
    json_response(['success' => false, 'message' => 'Invalid contact.'], 400);
}

try {
    $db = get_db();
    $contact = fetch_contact($db, $contactId);

    if (!$contact) {
        json_response(['success' => false, 'message' => 'Contact not found.'], 404);
    }

    // Decide the new type on the server from the stored value, never from user input.
    $newType = ($contact['type'] === 'Sales Lead') ? 'Support' : 'Sales Lead';

    $stmt = $db->prepare('UPDATE contacts SET type = ?, updated_at = NOW() WHERE id = ?');
    $stmt->execute([$newType, $contactId]);

    $updated = fetch_contact($db, $contactId);

    json_response([
        'success'    => true,
        'message'    => 'Contact switched to ' . $newType . '.',
        'type'       => $newType,
        'other_type' => ($newType === 'Sales Lead') ? 'Support' : 'Sales Lead',
        'updated_at' => format_date($updated['updated_at'], true),
    ]);
} catch (PDOException $e) {
    json_response(['success' => false, 'message' => 'Unable to switch the contact type.'], 500);
}
