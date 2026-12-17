<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../../../includes/auth.php';

requireAdmin();

require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../functions/eventFunction.php';
require_once __DIR__ . '/../../../functions/registerFunction.php';

$eventId = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);

if (isset($_GET['event_id']) && $_GET['event_id'] === ''){
    $eventId = null;
}

if ($eventId === false || ($eventId !== null && $eventId <= 0)){
    exit('Invalid event ID.');
}
elseif ($eventId !== null && getEvent($db, $eventId) === null){
    exit('Event not found.');
}

$registrations = getRegistrations($db, $eventId);

// Content-Type tells the browser that the content is CSV data.
// Content-Disposition Tells the browser to download the content as a file.
// Filename determines the downloaded file's name.
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="registrations.csv"');

// In my previous assignments I would put the scv in the server, with this I'm putting it in the browser.
$file = fopen('php://output', 'w');

// These Will be the column headings and tha last 3 arguments are comma separatos.
fputcsv($file, [
    'Event Title',
    'Event Date',
    'Name',
    'Email',
    'Registered At'
    ], ',', '"', '');

foreach ($registrations as $registration){

// we have this because we don't want to write empty visitor records into the CSV.
    if ($registration['registration_id'] !== null){

        fputcsv($file, [
            $registration['event_title'],
            $registration['event_date'],
            $registration['name'],
            $registration['email'],
            $registration['registered_at']
        ], ',', '"', '');
    }
}

fclose($file);
exit;
?>