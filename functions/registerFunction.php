<?php
declare(strict_types=1);

function addRegistration(PDO $db, int $eventId, string $name, string $email): bool{
 $sql = 'INSERT INTO registrations (event_id, name, email)
         VALUES (:event_id, :name, :email)';

 $statement = $db->prepare($sql);

 return $statement->execute([
    ':event_id' => $eventId,
    ':name' => $name,
    ':email' => $email,
 ]);
}

// Changed this functions so we can get all events or one specific event.
function getRegistrations(PDO $db, ?int $eventId = null): array{
        if ($eventId !== null){
                $sql = 'SELECT e.id AS event_id, e.title AS event_title, e.event_date, r.id AS registration_id, r.name, r.email, r.registered_at 
                        FROM events as e
                        LEFT JOIN registrations AS r
                        ON e.id = r.event_id
                        WHERE e.id = :event_id
                        ORDER BY e.event_date ASC, e.id ASC, r.name ASC';
                
                $statement = $db->prepare($sql);
                $statement->execute([':event_id' => $eventId]);

                return $statement->fetchAll(PDO::FETCH_ASSOC);
        }
        
        else{
                $sql = 'SELECT e.id AS event_id, e.title AS event_title, e.event_date, r.id AS registration_id, r.name, r.email, r.registered_at 
                        FROM events as e
                        LEFT JOIN registrations AS r
                        ON e.id = r.event_id
                        ORDER BY e.event_date ASC, e.id ASC, r.name ASC';
                return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }
        

}
?>