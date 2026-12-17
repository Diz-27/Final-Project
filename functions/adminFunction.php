<?php
declare(strict_types=1);

function getAdmin(PDO $db, string $username): ?array{
    $sql = 'SELECT a.id, a.username, a.password_hash
            FROM admins AS a
            WHERE a.username = :username';

       // we used this to bind the query and it returns a boolean.
    // :username is the named placeholder.
    $statement = $db->prepare($sql);
    $statement->execute([':username' => $username]);
    
    // the $admin variable is here to retrieve the results from my $statement
    $admin = $statement->fetch(PDO::FETCH_ASSOC);

    // This if statement is here if there's not a matching record. It will return null
    if ($admin === false){
        return null;
    }

    return $admin;
}
