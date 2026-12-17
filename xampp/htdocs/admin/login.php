<?php
declare(strict_types=1);
session_start();

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/adminFunction.php';

$username = '';
$password = '';
$message = '';
$admin = null;

// Verification area
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === ''){
        $message = 'Enter a username and a password.';
    }
    else{
        // we are calling the getAdmin function
      $admin = getAdmin($db, $username);

      // this checks if the admin exists and password_verify verifies the submitted password.
      // The first argument is the password the admin typed. The second argument is the password hash retrieved from the database.
      if ($admin !== null && password_verify($password, $admin['password_hash'])){

      // Never seen this but the replaces the session ID for security.
      session_regenerate_id(true);

      $_SESSION['admin_id'] = (int) $admin['id'];
      $_SESSION['admin_username'] = $admin['username'];

      header('Location: index.php');
      exit;
      }
    }
}




$pageTitle = 'Admin Login';

// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';

?>

<main>
    <h1>Administrator Login</h1>

<!-- Error messaging area -->
    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>


    <form action="login.php" method="post">
        <label for="username">Username: </label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>

        <label for="password">Password: </label>
        <input type="password" id="password" name="password" required>

        <p><button type="submit">Login</button></p>
    </form>
    

    <!-- Since I'm inside a different folder. I had to structure the link like this. -->
     <p><a href="../event-planner/index.php">Back to upcoming Events</a></p>
</main>

<?php
// For future reference, in order to see if I'm in the right directory.  do this to make sure below.
require_once __DIR__ . '/../../../includes/footer.php';
?>