<?php
declare(strict_types=1);
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';

$events = getUpcomingEvents($db);

$pageTitle = 'Home';

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<main>
    <h1>Welcome to Event Planner</h1>

     <!-- This message displays if there's no event present. -->
    <?php if (!$events): ?>
        <p>No events at this time.</p>
    <?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Location</th>
                <th>Description</th>
            </tr>
        </thead>

        <!-- Looping through the events from database. -->
        <!-- The Description <td> is a link so visitors can click and see the event details -->
        <tbody>
            <?php foreach($events as $event): ?>
                <tr>
                    <td><?= htmlspecialchars($event['title']) ?></td>
                    <td><?= htmlspecialchars($event['event_date']) ?></td>
                    <td><?= htmlspecialchars($event['location']) ?></td>
                    <td><a href="event.php?id=<?= (int)$event['id'] ?>">View Events Details</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</main>

<?php
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/footer.php';
?>