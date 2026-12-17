<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../../../includes/auth.php';

requireAdmin();

require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';

$title = '';
$eventDate = '';
$location = '';
$description = '';
$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim(filter_input(INPUT_POST, 'title') ?? '');
    $eventDate = trim(filter_input(INPUT_POST, 'event_date') ?? '');
    $location = trim(filter_input(INPUT_POST, 'location') ?? '');
    $description = trim(filter_input(INPUT_POST, 'description') ?? '');

    // This is the error handling area.
    if ($title === ''){
        $errors[] = 'Please enter a title for the event.';
    }
    if ($eventDate === ''){
        $errors[] = 'Please enter a date and time for this event.';
    }
    if ($location === ''){
        $errors[] = 'Please enter a location for this event.';
    }
    if ($description === ''){
        $errors[] = 'Please explain what type of event this will be.';
    }
    // Create and validate the date.
    $date = false;

    if ($eventDate !== '') {
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', $eventDate);

        if ($date === false ||
            $date->format('Y-m-d\TH:i') !== $eventDate) {

            $errors[] = 'Enter a valid event date and time.';
        }
    }

    // If there are no errors, add the event.
    if (!$errors) {

        $formattedDate = $date->format('Y-m-d H:i:s');


    try {

        if (addEvent($db, $title, $formattedDate, $location, $description)) {

            $message = 'Event successfully added.';

        } else {
            $errors[] = 'Unable to add the event.';
        }

    } catch (PDOException $e) {
        $errors[] = 'Unable to add the event. Please try again.';
    }
}
}

$pageTitle = 'Add Event';

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>


<main>
<h1>Add New Events Here</h1>

    <!-- Success messaging area. -->
    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Error messaging area. -->
    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form action="addEvent.php" method="POST">
    <div>
        <label for="title">Event Title</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required>
    </div>

    <div>
        <label for="event_date">Event Date and Time</label>
        <input type="datetime-local" id="event_date" name="event_date" value="<?= htmlspecialchars($eventDate) ?>" required>
    </div>

    <div>
        <label for="location">Location</label>
        <input type="text" id="location" name="location" value="<?= htmlspecialchars($location) ?>" required>
    </div>

    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($description) ?></textarea>
    </div>

    <button type="submit">Add Event</button>
    </form>

    <!-- Since this index is deep in this folder. I have to format the link like this. -->
    <p><a href="../event-planner/index.php">Back To Dashboard</a></p>
</main>

<?php
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/footer.php';
?>