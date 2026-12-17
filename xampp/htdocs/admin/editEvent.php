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
$event = null;
$errors = [];
$message = '';

// Validate the event id
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0){
    $errors[] = 'Invalid ID.';
}
else{
    // This else part is to determine if the registration should proceed. It could be past the date.
    $event = getEvent($db, $id);

    if($event === null){
        $errors[] = 'Event not found.';
    } 
    else{
        $title = $event['title'];
        $location = $event['location'];
        $description = $event['description'];

        // This converts the database date to HTML format.
        $date = new DateTime($event['event_date']);
        $eventDate = $date->format('Y-m-d\TH:i');
    }
}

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

    // If there are no errors, update the event.
    if (!$errors) {

        $formattedDate = $date->format('Y-m-d H:i:s');


        try {

            if (updateEvent($db, $id, $title, $formattedDate, $location, $description)) {

                $message = 'Event successfully updated.';

            } else {
                $errors[] = 'Unable to update the event.';
            }

        } catch (PDOException $e) {
            $errors[] = 'Unable to update the event. Please try again.';
        }
    }
}

$pageTitle = 'Update Event';

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<main>
<h1>Update Events Here</h1>

    <!-- Success messaging area. -->
    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Error messaging area. -->
    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <?php if ($event !== null): ?>
        <form action="editEvent.php?id=<?= (int) $event['id'] ?>" method="POST">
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

            <button type="submit">Update Event</button>
        </form>
    <?php endif; ?>

    <p><a href="index.php">Back To Dashboard</a></p>
</main>

<?php
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/footer.php';
?>