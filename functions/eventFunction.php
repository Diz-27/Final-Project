<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/database.php';


// This function filters the events by date. It will only show upcoming events.
function getUpcomingEvents(PDO $db): array{
    $sql = 'SELECT e.id, e.title, e.event_date, e.location, e.description
            FROM events AS e
            WHERE event_date >= CURRENT_DATE()
            ORDER BY event_date ASC';

    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function getEvent(PDO $db, int $id): ?array{
    $sql = 'SELECT e.id, e.title, e.event_date, e.location, e.description
            FROM events AS e
            WHERE e.id = :id';

    // we used this to bind the query and it doesn't return anything. It just runs it.
    // :id is the named placeholder.
    $statement = $db->prepare($sql);
    $statement->execute([':id' => $id]);
    
    // the $event variable is here to retrieve the results from my $statement
    $event = $statement->fetch(PDO::FETCH_ASSOC);

    // This if statement is here if there's not a matching record. It will return null
    if ($event === false){
        return null;
    }

    return $event;
}

function getAllEvents(PDO $db): array{
    $sql = 'SELECT e.id, e.title, e.event_date, e.location, e.description
            FROM events AS e
            ORDER BY event_date ASC';

    // I can use the query() function because the SQL statement doesn't contain any submitted variable values.
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function addEvent(PDO $db, string $title, string $eventDate, string $location, string $description): bool{
    $sql = 'INSERT INTO events (title, event_date, location, description)
         VALUES (:title, :event_date, :location, :description)';

 $statement = $db->prepare($sql);

 return $statement->execute([
    ':title' => $title,
    ':event_date' => $eventDate,
    ':location' => $location,
    ':description' => $description,
 ]);
}

function updateEvent(PDO $db, int $id, string $title, string $eventDate, string $location, string $description): bool{
    $sql = 'UPDATE events
            SET title = :title,
                event_date = :event_date,
                location = :location,
                description = :description
            WHERE id = :id';

    $statement = $db->prepare($sql);

    return $statement->execute([
        
        ':title' => $title,
        ':event_date' => $eventDate,
        ':location' => $location,
        ':description' => $description,
        ':id' => $id
        ]);
}

function deleteEvent(PDO $db, int $id): bool{
    $sql = 'DELETE FROM events
            WHERE id = :id';
    
    $statement = $db->prepare($sql);

    return $statement->execute([':id' => $id]);
}
?>