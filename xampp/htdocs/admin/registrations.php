<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../../../includes/auth.php';

requireAdmin();

require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/registerFunction.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';

// $registrations = getRegistrations($db);
// Updated Validations so I can get events for the upcoming dropdown.
$events = getAllEvents($db);
$errors = [];

$eventId = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);

//Since All Events option will be an empty, we need this so there won't be an error message.
if(isset($_GET['event_id']) && $_GET['event_id'] === ''){
    $eventId = null;
}

$registrations = [];

if ($eventId === false || ($eventId !== null && $eventId <= 0)){
    $errors[] = 'Invalid event ID.';
}
elseif ($eventId !== null && getEvent($db, $eventId) === null){
    $errors[] = 'Event not found.';
}

if (!$errors){
    $registrations = getRegistrations($db, $eventId);
}
// This is to contain the organized events and their associated visitors.
$groupedRegistrations = [];

foreach ($registrations as $registration){
    // We are getting the event ID from the current database row
    $eventID = (int) $registration['event_id'];

    // Checking to see if the event has been added to our grouped array
    if (!isset($groupedRegistrations[$eventID])){

    // If it doesn't exist in the array, then create it. This prevents duplicate event headings.
    $groupedRegistrations[$eventID] = [
        'title' => $registration['event_title'],
        'event_date' => $registration['event_date'],
        'registrations' => []
    ];
    }

    // This checks to see if someone has registered for the event.
    if ($registration['registration_id'] !== null) {

    // This appends the visitor's name and email to the appropriate event.
    $groupedRegistrations[$eventID]['registrations'][] = [
        'name' => $registration['name'],
        'email' => $registration['email']
    ];
    }
}



$pageTitle = 'Event Registrations';

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<main>
    <h1>Event Registrations</h1>

    // This is where we filter events.
    <form action="registrations.php" method="get">

        <label for="event_id">Filter by Event:</label>

        <select name="event_id" id="event_id">

            // The value="" represents all events
            <option value="">All Events</option>

            // The creats an option for every event in the database
            <?php foreach ($events as $event): ?>

                <option value="<?= (int) $event['id'] ?>"

                    <?php if ($eventId === (int) $event['id']): ?>
                        selected
                    <?php endif; ?>>

                    <?= htmlspecialchars($event['title']) ?>
                </option>

            <?php endforeach; ?>
        </select>

        <button type="submit">Filter</button>

        // This reloads the page without a selected event ID.
        <a href="registrations.php">Clear Filter</a>
    </form>

    <!-- This section will send my request to the CSV export file. -->
    <?php if (!$errors): ?>

        <form action="exportRegistrations.php" method="GET">

            <input type="hidden" name="event_id"
                value="<?= $eventId === null ? '' : (int) $eventId ?>">

            <button type="submit">Download CSV</button>

        </form>

    <?php endif; ?>

<!-- Error Messaging Area -->
    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <?php if ($errors): ?>
        <p>Unable To display registrations.</p>
    <?php elseif (!$groupedRegistrations): ?>
        <p>No events found.</p>
    <?php else: ?>

    <!-- Loops through each event -->
        <?php foreach ($groupedRegistrations as $event): ?>
            
            <h2><?= htmlspecialchars($event['title']) ?></h2>
            <p>Event Date: <?= htmlspecialchars($event['event_date']) ?></p>
            <p>Total Registrations: <?= count($event['registrations']) ?></p>

            <?php if (!$event['registrations']): ?>
                <p>No registrations for this event.</p>
            <?php else: ?>

                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loops through each visitor belonging to that event. -->
                        <?php foreach ($event['registrations'] as $registration): ?>

                            <tr>
                                <td><?= htmlspecialchars($registration['name']) ?></td>
                                <td><?= htmlspecialchars($registration['email'])  ?></td>
                            </tr>
                        <?php endforeach; ?>
                    
                    </tbody>
                </table>
            <?php endif; ?>

        <?php endforeach; ?>

    <?php endif; ?>

    <p><a href="index.php">Back to Dashboard</a></p>
</main>

<?php
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/footer.php';
?>