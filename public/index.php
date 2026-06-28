<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

use App\Core\Database;
use App\Core\Router;

$db     = new Database(config('db'));
$router = new Router();
$router->dispatch($db);
