<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../../../includes/auth.php';

requireAdmin();

require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';

$event = null;
$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

         // Validate the event ID.
    if ($id === null || $id === false || $id <= 0) {
        $errors[] = 'Invalid ID.';
    }
    else {
        $event = getEvent($db, $id);

        if ($event === null) {
            $errors[] = 'Event not found.';
        }
    }

    // Delete the event if there are no errors.
    if (!$errors) {
        try {
            // Check whether the event has registrations.
            $sql = 'SELECT COUNT(*) FROM registrations
                    WHERE event_id = :id';

            $statement = $db->prepare($sql);
            $statement->execute([':id' => $id]);

            $registrationCount = (int) $statement->fetchColumn();

            if ($registrationCount > 0) {
                $errors[] = 'Cannot delete an event that has registrations.';
            }
            else {
                if (deleteEvent($db, $id)) {
                    $message = 'Event successfully deleted.';
                }
                else {
                    $errors[] = 'Unable to delete the event.';
                }
            }
        }
        catch (PDOException $e) {
            $errors[] = 'Unable to delete the event. Please try again.';
        }
    }
}
else {
    $errors[] = 'Invalid request method.';
}

$pageTitle = 'Delete Event';

require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<main>
    <h1>Delete Event</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <p><a href="index.php">Back to Dashboard</a></p>
</main>

<?php
require_once __DIR__ . '/../../../includes/footer.php';
?>

