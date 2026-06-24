<?php

// Inicia a sessão para gerenciar autenticação e outras informações do usuário
session_start();

// Configura o fuso horário para São Paulo
date_default_timezone_set('America/Sao_Paulo');

// Autoload do Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Configurações do Slim Framework e do banco de dados
$app = new Slim\App(
    [
        'settings' => [
            'displayErrorDetails' => true,
            'db' => [
                'driver' => 'mysql',
                'host' => 'localhost',
                'database' => 'volunteerdb',
                'username' => 'root',
                'password' => 'admin123',
            ],
        ]
    ]
);

// Configura o Eloquent ORM para o banco de dados
$container = $app->getContainer();
$capsule = new Illuminate\Database\Capsule\Manager;
$capsule->addConnection($container['settings']['db']);
$capsule->setAsGlobal();
$capsule->bootEloquent();

$container['validator'] = function ($container) {
    return new App\Utils\Validator;
};

$container['flash'] = function ($container) {
    return new \Slim\Flash\Messages;
};

$container['auth'] = function ($container) {
    return new \App\Auth\Auth($container);
};

// Configura o Twig como motor de templates para o Slim
$container['view'] = function($container){
    $view = new Slim\Views\Twig(__DIR__ . '/../resources/views',[
        'cache' => false
    ]);
    
    $view->addExtension(new Slim\Views\TwigExtension(
        $container->router,
        $container->request->getUri()
    ));

    $view->getEnvironment()->addGlobal('flash', $container->flash);
    
    $view->getEnvironment()->addGlobal('auth', [
        'check' => $container->auth->check(),
        'user' => $container->auth->user(),
    ]);
    
    $view->getEnvironment()->addGlobal('auth', $container->auth);

    return $view;
};

$container['upload_directory'] = __DIR__ . '/../public/uploads';

$container['HomeController'] = function ($container) {
    return new \App\Controllers\HomeController($container);
};

$container['LoginController'] = function ($container) {
    return new \App\Controllers\Authenticate\LoginController($container);
};

$container['RegisterController'] = function ($container) {
    return new \App\Controllers\Authenticate\RegisterController($container);
};

$container['LogoutController'] = function ($container) {
    return new \App\Controllers\Authenticate\LogoutController($container);
};

$container['UserController'] = function ($container) {
    return new \App\Controllers\UserController($container);
};

$container['PostController'] = function ($container) {
    return new \App\Controllers\PostController($container);
};

$container['ActivityController'] = function ($container) {
    return new \App\Controllers\ActivityController($container);
};

$container['AddressController'] = function ($container) {
    return new \App\Controllers\AddressController($container);
};

$container['InstitutionController'] = function ($container) {
    return new \App\Controllers\InstitutionController($container);
};

$container['VolunteerController'] = function ($container) {
    return new \App\Controllers\VolunteerController($container);
};

$app->add(new App\Middleware\ErrorsMiddleware($container));

require_once __DIR__ . '/routes.php';