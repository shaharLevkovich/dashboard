<?php

$_SESSION['name'] = 'Shahar';

view("index.view.php", [
    'heading' => 'Home',
]);
