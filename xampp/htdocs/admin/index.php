<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../../../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';

$events = getAllEvents($db);

$pageTitle = 'Admin Dashboard';

require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';

?>

<main>
    <h2>Administrator Dashboard</h2>

    <p>
        Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?>!
    </p>

    <p>You have successfully logged in.</p>

    <h2>Manage Events</h2>

        <p><a href="addEvent.php">Add New Event</a></p>

        <?php if (!$events): ?>

            <p>No events found.</p>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Date and Time</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?= htmlspecialchars($event['title']) ?></td>

                            <td><?= htmlspecialchars($event['event_date']) ?></td>

                            <td><?= htmlspecialchars($event['location']) ?></td>

                            <td>
                                <a href="editEvent.php?id=<?= (int) $event['id'] ?>">
                                    Edit Event
                                </a>
                                 <form action="deleteEvent.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">

                                    <input type="hidden" name="id"
                                        value="<?= (int) $event['id'] ?>">

                                    <button type="submit">Delete Event</button>

                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

    <form action="logout.php" method="post">
        <button type="submit">Log Out</button>
    </form>

    <p><a href="registrations.php">View Registration</a></p>
</main>


<?php
require_once __DIR__ . '/../../../includes/footer.php';
?>