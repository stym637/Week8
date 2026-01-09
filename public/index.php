<?php

require_once "../vendor/autoload.php";
require_once "../db.php";
require_once "../app/models/Student.php";
require_once "../app/controllers/StudentController.php";

use Illuminate\Container\Container;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Events\Dispatcher;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Engines\PhpEngine;
use Illuminate\View\FileViewFinder;
use Illuminate\View\Factory;
use Illuminate\View\Compilers\BladeCompiler;


$container = new Container();


$filesystem = new Filesystem();
$dispatcher = new Dispatcher($container);

$bladeCompiler = new BladeCompiler(
    $filesystem,
    "../cache/views"
);

$resolver = new EngineResolver();
$resolver->register('blade', function () use ($bladeCompiler) {
    return new CompilerEngine($bladeCompiler);
});
$resolver->register('php', function () {
    return new PhpEngine();
});

$finder = new FileViewFinder($filesystem, ["../app/views"]);

$view = new Factory($resolver, $finder, $dispatcher);
$view->setContainer($container);


$studentModel = new Student($pdo);
$controller = new StudentController($studentModel, $view);

$page = $_GET['page'] ?? 'index';

switch ($page) {
    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'edit':
        $controller->edit($_GET['id']);
        break;

    case 'update':
        $controller->update($_GET['id']);
        break;

    case 'delete':
        $controller->delete($_GET['id']);
        break;

    default:
        $controller->index();
}
