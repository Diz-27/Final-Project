<?php
declare(strict_types=1);
// Access checks for pages that need a logged-in user.
// A page calls session_start() before it calls these functions.

// Send a visitor who is not logged in to the login page.
function requireAdmin(): void
{
    
    // TODO 2: when the session has no user id, redirect to login.php and stop the script.
     if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}
