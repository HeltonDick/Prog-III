<?php

namespace App\Controllers\Authenticate;

use App\Models\User;
use App\Controllers\Controller;
use Respect\Validation\Validator as v;

class RegisterController extends Controller
{
    public function register($request, $response)
    {
       if($request->isGet()) {
           return $this->container->view->render($response, 'register.twig');
       }

       $validation = $this->container->validator->validate($request, [
           'username' => v::notEmpty()->alnum()->length(3, 20),
           'email' => v::notEmpty()->noWhitespace()->email(),
           'password' => v::notEmpty()->length(6, null)
       ]);

       if ($validation->failed()) {
           return $response->withRedirect($this->container->router->pathFor('auth.register'));
       }

       $currentTime = new \DateTime();
       $currentTime->format('d/m/y H:i:s');

       User::create([
           'username' => $request->getParam('username'),
           'email' => $request->getParam('email'),
           'password' => password_hash($request->getParam('password'),       PASSWORD_DEFAULT),
            'confirmation_key' => 'dsadasdas',
            'confirmation_expires' => $currentTime
       ]);

       return $response->withRedirect($this->container->router->pathFor('auth.login'));
    }
}