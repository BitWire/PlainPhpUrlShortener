<?php
declare(strict_types=1);

use Bitwire\PlainUrlShortener\AppConfig;
use Bitwire\PlainUrlShortener\Database;
use Bitwire\PlainUrlShortener\Handler;

require __DIR__.'/vendor/autoload.php';

$config = new AppConfig('.env');
$database = new Database($config);
$handler = new Handler($database, $config);

//Rudimentary Router
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

match (true) {
    $method === 'GET' && ctype_digit(substr($path, 1)) => $handler->lookupAndRedirect(pathinfo($path, PATHINFO_BASENAME)),
    $method === 'POST' && $path === '/shorten'  => $handler->store(file_get_contents("php://input")),
    default => $handler->handleRedirect($_SERVER['REQUEST_URI']),
};
