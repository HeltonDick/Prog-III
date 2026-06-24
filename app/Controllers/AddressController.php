<?php

namespace App\Controllers;
use App\Models\Address;
use Respect\Validation\Validator as v;

class AddressController extends Controller{
    public function index($request, $response) {
        $data = [
            'addresses' => Address::all()
        ];

        return $this->container->view->render($response, 'address/index.twig', $data);
    }

    public function create($request, $response) {
        if($request->isGet()) {
            return $this->container->view->render($response, 'address/create.twig');
        }

        $validation = $this->container->validator->validate($request, [
            'city' => v::notEmpty()->length(3, 255),
            'district' => v::notEmpty()->length(3, 255),
            'street' => v::notEmpty()->length(3, 255),
            'number' => v::notEmpty()
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Prenencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('address.create'));
        }

        Address::create([
            'city' => $request->getParam('city'),
            'district' => $request->getParam('district'),
            'street' => $request->getParam('street'),
            'number' => $request->getParam('number'),
        ]);

        $this->container->flash->addMessage('success', 'Endereço criado com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('address.create'));
    }

    public function edit($request, $response, $param) {
        $data = [
            'address' => Address::find($param['id'])
        ];

        return $this->container->view->render($response, 'address/edit.twig', $data);
    }

    public function update($request, $response, $param) {
        $address = Address::find($param['id']);

        $validation = $this->container->validator->validate($request, [
            'city' => v::notEmpty()->length(3, 255),
            'district' => v::notEmpty()->length(3, 255),
            'street' => v::notEmpty()->length(3, 255),
            'number' => v::notEmpty()
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Preencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('address.edit'));
        }

        $address->city = $request->getParam('city');
        $address->district = $request->getParam('district');
        $address->street = $request->getParam('street');
        $address->number = $request->getParam('number');
        $address->save();

        $this->container->flash->addMessage('success', 'Endereço editada com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('address.edit', ['id' => $address->id]));
    }
    
    public function delete($request, $response, $param) {
        $address = Address::find($request->getParam('id'));

        if ($address) {
            $address->delete();
            $this->container->flash->addMessage('success', 'Endereço deletada com sucesso!');
        } else {
            $this->container->flash->addMessage('error', 'Endereço não encontrada!');
        }

        return $response->withRedirect($this->container->router->pathFor('address.index'));
    }
}