<?php
declare(strict_types=1);
// For future reference, in order to see if I'm in the right directory. 
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';
require_once __DIR__ . '/../../../functions/registerFunction.php';

$event = null;
$name = '';
$email = '';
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
    //   This is hove we get the date comparison in order to register
    //  subtr($event['event_date], 0, 10) will display something like 2026-12-15
    //  date('Y-m-d') is Year-month-day 2026-12-11 and >= indicates today or later date.
    } elseif (substr($event['event_date'], 0, 10) < date ('Y-m-d')){
        $errors[] = 'Registration is closed for this event.';
    }
}

// INPUT_POST retrieves submitted form info
// Validate name and email
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim(filter_input(INPUT_POST, 'username') ?? '');
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');

    // This is the error handling area.
    if ($name === ''){
        $errors[] = 'Please enter your name.';
    }
    if ($email === ''){
        $errors[] = 'Please enter your email address.';
    }
     elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = 'Please enter a valid email address.';
     }

    if (!$errors){

        try{
            if(addRegistration($db, $id, $name, $email)){
                $message = 'Thank you, ' . $name . '! You have registered for ' . $event['title'] . '.';
            }
            else{
                $errors[] = 'Registration failed. Try again.';
            }
        }
        catch(PDOException $e){
            $errors[] = 'Registration failed. Try again.';
        }
    }
}





$pageTitle = 'Register For Event';

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<main>
<h1>Register for Events</h1>

<!-- Error messaging area. -->
<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<!-- Confirmation Area -->
     <?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message) ?></p>

    <?php elseif ($event !== null && substr($event['event_date'], 0, 10) >= date('Y-m-d')): ?>

        <h2><?= htmlspecialchars($event['title']) ?></h2>

        <p>Date: <?= htmlspecialchars($event['event_date']) ?></p>
        <p>Location: <?= htmlspecialchars($event['location']) ?></p>

        <form action="register.php?id=<?= (int) $event['id'] ?>" method="post">
            <label for="username">Full Name: </label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($name) ?>" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?=htmlspecialchars($email) ?>" required>

            <p><button type="submit">Register</button></p>
        </form>

    <?php endif; ?>

    <p><a href="index.php">Back to upcoming Events</a></p>

</main>

<?php
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/footer.php';
?>