<?php

require "config/database.php";

spl_autoload_register(function ($classname) {
    $path = $classname . '.php';
    if (is_file($path))
        require($path);
});

use \core\Core;

$core = \core\Core::getInstance();
$core->Initialize();
$core->Run();
$core->Done();