<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Illuminate\Filesystem\Filesystem;
use Illuminate\Events\Dispatcher;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\PhpEngine;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\FileViewFinder;
use Illuminate\View\Factory;

use App\Models\Student;
use App\Controllers\StudentController;

// Setup DB
$pdo = require __DIR__ . '/../db.php';

// Setup Blade
$viewsPath = realpath(__DIR__ . '/../app/views') ?: (__DIR__ . '/../app/views');
$cachePath = realpath(__DIR__ . '/../cache/views') ?: (__DIR__ . '/../cache/views');

$filesystem = new Filesystem();
$dispatcher = new Dispatcher();

$bladeCompiler = new BladeCompiler($filesystem, $cachePath);

$resolver = new EngineResolver();
$resolver->register('blade', function () use ($bladeCompiler) {
    return new CompilerEngine($bladeCompiler);
});
$resolver->register('php', function () {
    return new PhpEngine();
});

$finder = new FileViewFinder($filesystem, [$viewsPath]);
$blade = new Factory($resolver, $finder, $dispatcher);

// Include class files manually
require_once __DIR__ . '/../app/models/Student.php';
require_once __DIR__ . '/../app/controllers/StudentController.php';

// Instantiate dependencies
$studentModel = new Student($pdo);
$controller = new StudentController($studentModel, $blade);

// Simple Router
$page = $_GET['page'] ?? 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$method = $_SERVER['REQUEST_METHOD'];

switch ($page) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'store':
        if ($method === 'POST') {
            $controller->store($_POST);
        } else {
            header('Location: ?page=index');
        }
        break;
    case 'edit':
        if ($id !== null) {
            $controller->edit($id);
        } else {
            header('Location: ?page=index');
        }
        break;
    case 'update':
        if ($method === 'POST' && $id !== null) {
            $controller->update($id, $_POST);
        } else {
            header('Location: ?page=index');
        }
        break;
    case 'delete':
        if ($id !== null) {
            $controller->delete($id);
        } else {
            header('Location: ?page=index');
        }
        break;
    default:
        $controller->index();
        break;
}
