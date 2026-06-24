<?php

namespace App\Controllers;
use App\Models\Activity;
use Respect\Validation\Validator as v;

class ActivityController extends Controller {
    public function index($request, $response) {
        $data = [
            'activities' => Activity::all()
        ];

        return $this->container->view->render($response, 'activity/index.twig', $data);
    }

    public function create($request, $response) {
        if($request->isGet()) {
            return $this->container->view->render($response, 'activity/create.twig');
        }

        $validation = $this->container->validator->validate($request, [
            'name' => v::notEmpty()->length(3, 255),
            'description' => v::notEmpty()
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Prenencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('activity.create'));
        }

        Activity::create([
            'name' => $request->getParam('name'),
            'description' => $request->getParam('description'),
        ]);

        $this->container->flash->addMessage('success', 'Atividade criada com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('activity.create'));
    }

    public function edit($request, $response, $param) {
        $data = [
            'activity' => Activity::find($param['id'])
        ];

        return $this->container->view->render($response, 'activity/edit.twig', $data);
    }

    public function update($request, $response, $param) {
        $activity = Activity::find($param['id']);

        $validation = $this->container->validator->validate($request, [
            'name' => v::notEmpty()->length(3, 255),
            'description' => v::notEmpty()
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Preencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('activity.edit'));
        }

        $activity->name = $request->getParam('name');
        $activity->description = $request->getParam('description');
        $activity->save();

        $this->container->flash->addMessage('success', 'Atividade editada com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('activity.edit', ['id' => $activity->id]));
    }

    public function delete($request, $response, $param) {
        $activity = Activity::find($request->getParam('id'));

        if ($activity) {
            $activity->delete();
            $this->container->flash->addMessage('success', 'Atividade deletada com sucesso!');
        } else {
            $this->container->flash->addMessage('error', 'Atividade não encontrada!');
        }

        return $response->withRedirect($this->container->router->pathFor('activity.index'));
    }
}