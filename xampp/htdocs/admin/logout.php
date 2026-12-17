<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../../../includes/database.php';
$_SESSION = []; // Empty the array for this request.

// Expire the session cookie using the same path and domain.
if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 3600, // One hour ago. set time to a past date/time.
        'path' => $cookie['path'],
        'domain' => $cookie['domain'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
    ]);
}

session_destroy(); // Delete the saved session data on the server.

// header() tells the browser to navigate to another page.
header('Location: login.php');
exit;
?>