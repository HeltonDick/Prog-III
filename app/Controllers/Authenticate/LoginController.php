<?php 

namespace App\Controllers\Authenticate;

use App\Controllers\Controller;

class LoginController extends Controller{
    public function Login($request, $response){
        if($request->isGet()) {
            return $this->container->view->render($response, 'login.twig');
        }

        if(!$this->container->auth->attempt($request->getParam('email'), $request->getParam('password'))) {
            return $response->withRedirect($this->container->router->pathFor('auth.login'));
        }
        
        return $response->withRedirect($this->container->router->pathFor('home'));
    }

    public function Logout($request, $response){
        $this->container->auth->logout();
        return $response->withRedirect($this->container->router->pathFor('home'));
    }
}