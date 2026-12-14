<?php
declare(strict_types=1);

// Load Composer's autoloader to automatically load classes without manually specifying file paths
require_once __DIR__ . "/../../vendor/autoload.php";

// Import the App class to use it without writing its full namespace (e.g. new App() instead of new Framework\App())
use Framework\App;

$app = new App();

// Return the App instance to the file(public/inxdex.php) that includes the bootstrap file
return $app;
?>