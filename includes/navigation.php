<nav>
    <ul>

        <li>
            <a href="/239-Fall-2026/Final/xampp/htdocs/event-planner/index.php">
                Upcoming Events
            </a>
        </li>

        <?php if (isset($_SESSION['admin_id'])): ?>

            <li>
                <a href="/239-Fall-2026/Final/xampp/htdocs/admin/index.php">
                    Admin Dashboard
                </a>
            </li>

            <li>
                <a href="/239-Fall-2026/Final/xampp/htdocs/admin/addEvent.php">
                    Add Event
                </a>
            </li>

            <li>
                <a href="/239-Fall-2026/Final/xampp/htdocs/admin/registrations.php">
                    View Registrations
                </a>
            </li>

            <li>
                <form action="/239-Fall-2026/Final/xampp/htdocs/admin/logout.php"
                      method="POST">

                    <button type="submit">Log Out</button>

                </form>
            </li>

        <?php else: ?>

            <li>
                <a href="/239-Fall-2026/Final/xampp/htdocs/admin/login.php">
                    Admin Login
                </a>
            </li>

        <?php endif; ?>

    </ul>
</nav>