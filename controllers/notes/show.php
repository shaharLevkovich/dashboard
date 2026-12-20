<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$currentUserId = 1;

/*shorter version than later
$note = $db->query('select * from notes where id = :id', [
    'id' => $_GET['id']
])->findOrFail();*/


//in this section because we can have a problem that the user can write things that will ruin the db and 
//we usually should not send all of the parameters to avoid that in this case we authorized that this is 
//our user and do one big query with all the information
$id = $_GET['id']; //what was pass through the query string

$note = $db->query('select * from notes where id = :id', ['id' =>$id])->findOrFail();

authorize($note['user_id'] === $currentUserId);


view("notes/show.view.php", [
    'heading' => 'Note',
    'note' => $note
]);