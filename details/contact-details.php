<?php
// Contact Details page (HTML fragment, loaded into #main-content via AJAX).
// Usage: details/contact-details.php?id=<contact id>

require_once __DIR__ . '/helpers.php';

if (current_user_id() === null) {
    http_response_code(401);
    echo '<div class="error">You must be logged in to view this page.</div>';
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    echo '<div class="error">Invalid contact.</div>';
    exit;
}

try {
    $db = get_db();
    $contact = fetch_contact($db, $id);

    if (!$contact) {
        http_response_code(404);
        echo '<div class="error">Contact not found.</div>';
        exit;
    }

    $stmt = $db->prepare(
        "SELECT n.comment, n.created_at,
                CONCAT(u.firstname, ' ', u.lastname) AS author
           FROM notes n
           LEFT JOIN users u ON u.id = n.created_by
          WHERE n.contact_id = ?
          ORDER BY n.created_at DESC, n.id DESC"
    );
    $stmt->execute([$id]);
    $notes = $stmt->fetchAll();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<div class="error">Unable to load the contact right now.</div>';
    exit;
}

$isSales = ($contact['type'] === 'Sales Lead');
$otherType = $isSales ? 'Support' : 'Sales Lead';
$isMine = ((int) $contact['assigned_to'] === current_user_id());
$fullName = trim($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname']);
?>
<div id="contact-details" data-contact-id="<?= (int) $contact['id'] ?>">

    <div class="details-header">
        <div>
            <h1><?= h($fullName) ?></h1>
            <p class="details-meta">
                Created on <span><?= h(format_date($contact['created_at'])) ?></span>
                by <span><?= h($contact['creator_name'] ?? 'Unknown') ?></span><br>
                Updated on <span id="detail-updated"><?= h(format_date($contact['updated_at'], true)) ?></span>
            </p>
        </div>

        <div class="details-actions">
            <button type="button" class="btn" id="assign-btn"
                    data-action="assign" <?= $isMine ? 'disabled' : '' ?>>
                Assign to me
            </button>
            <button type="button" class="btn" id="switch-btn"
                    data-action="switch" data-type="<?= h($otherType) ?>">
                Switch to <?= h($otherType) ?>
            </button>
        </div>
    </div>

    <div id="details-message" aria-live="polite"></div>

    <div class="card details-grid">
        <div>
            <strong>Email</strong>
            <p><?= h($contact['email']) ?></p>
        </div>
        <div>
            <strong>Telephone</strong>
            <p><?= h($contact['telephone']) ?></p>
        </div>
        <div>
            <strong>Company</strong>
            <p><?= h($contact['company']) ?></p>
        </div>
        <div>
            <strong>Type</strong>
            <p>
                <span id="detail-type" class="badge <?= $isSales ? 'sales-lead' : 'support' ?>">
                    <?= h(strtoupper($contact['type'])) ?>
                </span>
            </p>
        </div>
        <div>
            <strong>Assigned To</strong>
            <p id="detail-assigned"><?= h($contact['assigned_name'] ?? 'Unassigned') ?></p>
        </div>
    </div>

    <div class="card notes-section">
        <h2>Notes</h2>

        <div id="notes-list">
            <?php foreach ($notes as $note): ?>
                <div class="note">
                    <p class="note-author"><?= h($note['author'] ?? 'Unknown') ?></p>
                    <p class="note-comment"><?= nl2br(h($note['comment'])) ?></p>
                    <p class="note-date"><?= h(format_date($note['created_at'], true)) ?></p>
                </div>
            <?php endforeach; ?>

            <?php if (!$notes): ?>
                <p id="no-notes" class="note-date">No notes yet.</p>
            <?php endif; ?>
        </div>

        <form id="note-form" action="details/add-note.php" method="POST">
            <input type="hidden" name="contact_id" value="<?= (int) $contact['id'] ?>">

            <div class="form-group">
                <label for="comment">Add a note about <?= h($contact['firstname']) ?></label>
                <textarea id="comment" name="comment" rows="5" maxlength="5000"
                          placeholder="Enter details here" required></textarea>
            </div>

            <button type="submit" class="btn">Add Note</button>
        </form>
    </div>

</div>
