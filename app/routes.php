<?php

$app->get('/', 'HomeController:index')->setName('home');

$app->group('/auth', function($app) {
    $app->map(['GET', 'POST'], '/login', 'LoginController:Login')
    ->setName('auth.login');

    $app->map(['GET', 'POST'], '/register', 'RegisterController:register')->setName('auth.register');

    $app->get('/logout', 'LogoutController:logout')
    ->setName('auth.logout');
});

$app->group('/post', function($app) {
    $app->map(['GET', 'POST'], '/criar', 'PostController:create')
    ->setName('post.create');
    
    $app->get('/deletar', 'PostController:delete')
    ->setName('post.delete');
    
    $app->get('/edit/{id}', 'PostController:edit')
    ->setName('post.edit');

    $app->post('/edit/{id}', 'PostController:update');
});

$app->group('/activity', function($app) {
    $app->get('', 'ActivityController:index')
    ->setName('activity.index');

    $app->map(['GET', 'POST'], '/create', 'ActivityController:create')
    ->setName('activity.create');
    
    $app->get('/delete', 'ActivityController:delete')
    ->setName('activity.delete');

    $app->get('/edit/{id}', 'ActivityController:edit')
    ->setName('activity.edit');

    $app->post('/edit/{id}', 'ActivityController:update');
});

$app->group('/address', function($app) {
    $app->get('', 'AddressController:index')
    ->setName('address.index');

    $app->map(['GET', 'POST'], '/create', 'AddressController:create')
    ->setName('address.create');

    $app->get('/delete', 'AddressController:delete')
    ->setName('address.delete');

    $app->get('/edit/{id}', 'AddressController:edit')
    ->setName('address.edit');

    $app->post('/edit/{id}', 'AddressController:update');
});

$app->group('/institution', function($app) {
    $app->get('', 'InstitutionController:index')
    ->setName('institution.index');

    $app->map(['GET', 'POST'], '/create', 'InstitutionController:create')->setName('institution.create');

    $app->get('/delete', 'InstitutionController:delete')
    ->setName('institution.delete');

    $app->get('/edit/{id}', 'InstitutionController:edit')
    ->setName('institution.edit');

    $app->post('/edit/{id}', 'InstitutionController:update');
});

$app->group('/user', function($app){
    $app->map(['GET', 'POST'], '/avatar', 'UserController:avatar')->setName('user.avatar');
});

$app->group('/volunteer', function($app) {

    $app->get('', 'VolunteerController:index')
        ->setName('volunteer.index');

    $app->map(['GET', 'POST'], '/create', 'VolunteerController:create')
        ->setName('volunteer.create');

    $app->post('/subscribe/{id}', 'VolunteerController:subscribe')
        ->setName('volunteer.subscribe');

    $app->get('/delete', 'VolunteerController:delete')
        ->setName('volunteer.delete');

    $app->get('/edit/{id}', 'VolunteerController:edit')
        ->setName('volunteer.edit');

    $app->post('/edit/{id}', 'VolunteerController:update');

    $app->get('/myactivities', 'VolunteerController:myActivities')
        ->setName('volunteer.myactivities');
});