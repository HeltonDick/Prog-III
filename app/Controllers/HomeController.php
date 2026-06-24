<?php

namespace App\Controllers;

use App\Models\Volunteer;

class HomeController extends Controller
{
    public function index($request, $response)
    {
        $data = [
            'volunteers' => Volunteer::with(
                'institution',
                'activity',
                'address',
                'users'
            )->get()
        ];

        return $this->container->view->render(
            $response,
            'index.twig',
            $data
        );
    }
}