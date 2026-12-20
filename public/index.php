<?php

use Core\Session;

session_start();

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'Core/functions.php';

spl_autoload_register(function($class){
//the class is now coming Core\Database because of the namespace we need to switch the \ to / this is what happen in the next line to find to right route to the file
    $class = str_replace('\\',DIRECTORY_SEPARATOR, $class);
    require base_path("{$class}.php");
});

require base_path('bootstrap.php');

$router = new \Core\Router();

$routes = require base_path('routes.php');

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];

$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

$router->route($uri, $method);

Session::unflash();


/*

$config = require('config.php');

$db = new Database($config['database']);

$id = $_GET['id']; //accept the id from the url parameters
$query = "select * from posts where id = ?";

$post = $db->query($query, [$id])->fetch();*/

/*another option instead of the ? and the we send to rhe query function
 associative array
$query = "select * from posts where id = :id";

$post = $db->query($query, [':id' => $id])->fetch();
*/
