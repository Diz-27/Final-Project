<?php
declare(strict_types=1);

// $username = 'admin';
// $password = 'finalproject';


// FOLDER DIRECTORY ISSUES?
// Looking for parent up, but it's in another folder? The error?
$config = require dirname($_SERVER['DOCUMENT_ROOT']) . '/config/db-config.php';

// ***** This is a debugging statement. Use it to make sure you're connected to the directory. *****
// echo(dirname($_SERVER['DOCUMENT_ROOT']) . '/config/db-config.php');

$dsn = 'mysql:host=' . $config['host'] . ';dbname=event_planner';

// $db = new PDO($dsn, $config['user'], $config['password'], [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
//    //Rows come back keyed by column name. 
// ]);

// This is the PDO object

try{
    $db = new PDO($dsn,$config['user'] , $config['password'],
   [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
   //Rows come back keyed by column name.  
   );
   //*****Uncomment below if you need to debug. *****
    // echo('Successfully linked to database.');
} catch (PDOException $e){
    echo($e->getMessage());
    exit('Database connection failed.');
}
?>
