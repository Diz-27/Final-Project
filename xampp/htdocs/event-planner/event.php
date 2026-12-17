<?php
declare(strict_types=1);

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';

$event = null;
$message = '';

// Validate the event id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0){
    $message = 'Invalid ID.';
}
else{
    $event = getEvent($db, $id);

    if($event === null){
        $message = 'Event not found.';
    }
}




$pageTitle = 'Upcoming Event';

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<main>
    <h1>Upcoming Event</h1>

    <!-- Validating Events -->
    <?php if ($message !== ''): ?>

    <p><?= htmlspecialchars($message) ?></p>

    <?php else: ?>
        <p><?= htmlspecialchars($event['title']) ?></p>
        <p><?= htmlspecialchars($event['event_date']) ?></p>
        <p><?= htmlspecialchars($event['location']) ?></p>
        <p><?= htmlspecialchars($event['description']) ?></p>

        <!-- This is hove we get the date comparison in order to register
        subtr($event['event_date], 0, 10) will display something like 2026-12-15 -->
        <!-- date('Y-m-d') is Year-month-day 2026-12-11 and >= indicates today or later date. -->
            <?php if (substr($event['event_date'], 0, 10) >= date('Y-m-d')): ?>

            <p>
                <a href="register.php?id=<?= (int) $event['id'] ?>">Register for Event</a>
            </p>

            <?php else: ?>

            <p>Registration is closed for this event.</p>

            <?php endif; ?>
    <?php endif; ?>

    <p><a href="index.php">Back To upcoming Events</a></p>
</main>

<?php
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/footer.php';
?>