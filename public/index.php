<?php
$sessionPath = __DIR__ . '/../sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/Models/Video.php';
require_once __DIR__ . '/../src/Controllers/VideoController.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Controllers/HomeController.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/VideoController.php';
require_once __DIR__ . '/../src/Models/Comment.php';
require_once __DIR__ . '/../src/Controllers/CommentController.php';
require_once __DIR__ . '/../src/Models/Category.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\VideoController;
use App\Models\Video;
use App\Controllers\CommentController;

$router = new Router();

$router->add('GET', '/test', [new HomeController(), 'test']);
$router->add('POST', '/comment/add', [new CommentController(), 'add']);
$router->add('GET', '/register', [new AuthController(), 'register']);
$router->add('POST', '/register', [new AuthController(), 'register']);
$router->add('GET', '/login', [new AuthController(), 'login']);
$router->add('POST', '/login', [new AuthController(), 'login']);
$router->add('GET', '/logout', [new AuthController(), 'logout']);

$router->add('GET', '/', function() {
    $videoModel = new Video();
    $videos = $videoModel->getAll();
    require __DIR__ . '/../views/home.php';
});

$router->add('GET', '/upload', [new VideoController(), 'uploadForm']);
$router->add('POST', '/upload', [new VideoController(), 'upload']);
$router->add('GET', '/stream', [new VideoController(), 'stream']);


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($method, $uri);
?>