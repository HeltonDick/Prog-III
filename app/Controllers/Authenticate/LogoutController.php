<?php

namespace App\Controllers\Authenticate;

use App\Controllers\Controller;

class LogoutController extends Controller {
    public function logout($request, $response){
        if(isset($_SESSION['user'])){
            unset($_SESSION['user']);
            return $response->withRedirect($this->container->router->pathFor('home'));
        }
    }
}