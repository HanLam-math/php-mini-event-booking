<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\EventController;
use App\Controllers\HomeController;
use App\Controllers\BookingController;
use App\Support\Env;
use App\Support\Response;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();
$dotenv->required(['APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'ORGANIZER_NAME', 'MAX_TICKETS_PER_REQUEST']);

$config = require dirname(__DIR__) . '/config/app.php';
$events = require dirname(__DIR__) . '/src/Data/events.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($path === '/' && $method === 'GET') {
    $controller = new HomeController();
    $data = $controller->index($config, $events);
    require dirname(__DIR__) . '/views/home.php';
    exit;
}

if ($path === '/events' && $method === 'GET') {
    (new EventController())->index($events);
}
if ($path === '/events' && $method === 'HEAD') {
    (new EventController())->head();
}
if ($path === '/events' && !in_array($method, ['GET', 'HEAD'], true)) {
    Response::json(405, ['error' => 'Method Not Allowed'], ['Allow' => 'GET, HEAD']);
}
if ($path === '/bookings' && $method === 'POST') {
    (new BookingController())->store($events, $config);
}
if ($path === '/bookings' && $method === 'OPTIONS') {
    (new BookingController())->options();
}
if ($path === '/bookings' && !in_array($method, ['POST', 'OPTIONS'], true)) {
    Response::json(405, ['error' => 'Method Not Allowed'], ['Allow' => 'POST, OPTIONS']);
}

Response::json(404, ['error' => 'Not Found']);
 