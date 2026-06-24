<?php

namespace App\Controllers;
use App\Models\Institution;
use App\Models\Address;
use Respect\Validation\Validator as v;

class InstitutionController extends Controller {
    public function index($request, $response) {
        $data = [
            'institutions' => Institution::all()
        ];

        return $this->container->view->render($response, 'institution/index.twig', $data);
    }

    public function create($request, $response) {
        if($request->isGet()) {
            return $this->container->view->render($response, 'institution/create.twig');
        }

        $validation = $this->container->validator->validate($request, [
            'name' => v::notEmpty()->length(3,255),
            'cnpj' => v::notEmpty()->length(14),
            'description' => v::notEmpty(),
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Prenencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('institution.create'));
        }

        // cria endereço
        $address = Address::create([
            'city' => $request->getParam('city'),
            'district' => $request->getParam('district'),
            'street' => $request->getParam('street'),
            'number' => $request->getParam('number'),
        ]);
        //

        $cnpj = preg_replace('/\D/', '', $request->getParam('cnpj'));
        Institution::create([
            'name' => $request->getParam('name'),
            'cnpj' => $cnpj,
            'description' => $request->getParam('description'),
            'addressid' => $address->id
        ]);

        $this->container->flash->addMessage('success', 'Instituição criada com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('institution.create'));
    }

    public function edit($request, $response, $param) {
        $institution = Institution::find($param['id']);

        return $this->container->view->render(
            $response,
            'institution/edit.twig',
            [
                'institution' => $institution,
                'address' => $institution->address
            ]
        );
    }

    public function update($request, $response, $param) {
        $institution = Institution::find($param['id']);

        $validation = $this->container->validator->validate($request, [
            'name' => v::notEmpty()->length(3,255),
            'cnpj' => v::notEmpty()->length(14),
            'description' => v::notEmpty(),
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Preencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('institution.edit'));
        }

        $institution->name = $request->getParam('name');
        $institution->cnpj = preg_replace('/\D/', '', $request->getParam('cnpj'));
        $institution->description = $request->getParam('description');
        $institution->save();

        if ($institution->address) {

            $institution->address->city = $request->getParam('city');
            $institution->address->district = $request->getParam('district');
            $institution->address->street = $request->getParam('street');
            $institution->address->number = $request->getParam('number');

            $institution->address->save();
        }

        if (!$institution->address) {

            $address = Address::create([
                'city' => $request->getParam('city'),
                'district' => $request->getParam('district'),
                'street' => $request->getParam('street'),
                'number' => $request->getParam('number'),
            ]);

            $institution->addressid = $address->id;
            $institution->save();
        }

        $this->container->flash->addMessage('success', 'Instituição editada com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('institution.edit', ['id' => $institution->id]));
    }

    public function delete($request, $response, $param) {
        $institution = Institution::find($request->getParam('id'));

        if ($institution) {
            $institution->delete();
            $this->container->flash->addMessage('success', 'Instituição deletada com sucesso!');
        }
        else {
            $this->container->flash->addMessage('error', 'Instituição não encontrada!');
        }

        return $response->withRedirect($this->container->router->pathFor('institution.index'));
    }
}