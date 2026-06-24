<?php

namespace App\Controllers;
use App\Models\Volunteer;
use App\Models\Institution;
use App\Models\Address;
use App\Models\Activity;
use App\Models\VolunteerSubscription;
use Respect\Validation\Validator as v;

class VolunteerController extends Controller {
    public function index($request, $response) {
        $data = [
            'Volunteers' => Volunteer::with(
                'institution',
                'activity',
                'address',
                'users'
            )->get()
        ];

        return $this->container->view->render($response, 'Volunteer/index.twig', $data);
    }

    public function create($request, $response) {
        if($request->isGet()) {
            return $this->container->view->render($response, 'volunteer/create.twig', [
                'institutions' => Institution::all(),
                'activities' => Activity::all()
            ]);
        }

        $validation = $this->container->validator->validate($request, [
            'startday' => v::notEmpty(),
            'starthour' => v::notEmpty(),
            'endhour' => v::notEmpty(),
            'vacancies' => v::intVal()->positive(),

            'institutionid' => v::notEmpty(),
            'activityid' => v::notEmpty()
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage(
                'error',
                'Preencha todos os campos corretamente!'
            );

            return $response->withRedirect(
                $this->container->router->pathFor('volunteer.create')
            );
        }

        $address = Address::create([
            'city' => $request->getParam('city'),
            'district' => $request->getParam('district'),
            'street' => $request->getParam('street'),
            'number' => $request->getParam('number'),
        ]);

        Volunteer::create([
            'startday' => $request->getParam('startday'),
            'starthour' => $request->getParam('starthour'),
            'endhour' => $request->getParam('endhour'),
            'vacancies' => $request->getParam('vacancies'),

            'institutionid' => $request->getParam('institutionid'),
            'activityid' => $request->getParam('activityid'),

            'addressid' => $address->id,
        ]);

        $this->container->flash->addMessage('success', 'Voluntariado criado com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('volunteer.index'));
    }

    public function edit($request, $response, $param) {
        $volunteer = Volunteer::find($param['id']);

       return $this->container->view->render($response, 'volunteer/edit.twig',
            [
                'volunteer' => $volunteer,
                'address' => $volunteer->address,

                'institutions' => Institution::all(),
                'activities' => Activity::all()
            ]
        );
    }

    public function update($request, $response, $param) {
        $volunteer = Volunteer::find($param['id']);

        $validation = $this->container->validator->validate($request, [
            'startday' => v::notEmpty(),
            'starthour' => v::notEmpty(),
            'endhour' => v::notEmpty(),
            'vacancies' => v::intVal()->positive(),

            'institutionid' => v::notEmpty(),
            'activityid' => v::notEmpty()

        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Preencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('volunteer.edit'));
        }

        $volunteer->startday = $request->getParam('startday');
        $volunteer->starthour = $request->getParam('starthour');
        $volunteer->endhour = $request->getParam('endhour');
        $volunteer->vacancies = $request->getParam('vacancies');
        $volunteer->institutionid = $request->getParam('institutionid');
        $volunteer->activityid = $request->getParam('activityid');
        $volunteer->save();

        if ($volunteer->address) {

            $volunteer->address->city = $request->getParam('city');
            $volunteer->address->district = $request->getParam('district');
            $volunteer->address->street = $request->getParam('street');
            $volunteer->address->number = $request->getParam('number');

            $volunteer->address->save();

        }
        if (!$volunteer->address) {
            $address = Address::create([
                'city' => $request->getParam('city'),
                'district' => $request->getParam('district'),
                'street' => $request->getParam('street'),
                'number' => $request->getParam('number'),
            ]);

            $volunteer->addressid = $address->id;
            $volunteer->save();
        }

        $this->container->flash->addMessage('success', 'Voluntariado atualizado com sucesso!');

        return $response->withRedirect($this->container->router->pathFor('volunteer.edit', ['id' => $volunteer->id]));
    }

    public function delete($request, $response) {
        $volunteer = Volunteer::find($request->getParam('id'));

        if ($volunteer) {
            $volunteer->delete();
            $this->container->flash->addMessage('success', 'Voluntariado removido com sucesso!');
        } 
        else {
            $this->container->flash->addMessage('error', 'Voluntariado não encontrado!');
        }

        return $response->withRedirect(
            $this->container->router->pathFor('volunteer.index')
        );
    }

    public function subscribe($request, $response, $param) {
    $volunteer = Volunteer::find($param['id']);

    if (!$volunteer) {
        $this->container->flash->addMessage('error','Atividade não encontrada!');
        return $response->withRedirect($this->container->router->pathFor('volunteer.index'));
    }

    $user = $this->container->auth->user();

    $exists = VolunteerSubscription::where('volunteer_id',$volunteer->id
    )->where(
        'user_id',
        $user->id
    )->exists();

    if ($exists) {
        $this->container->flash->addMessage(
            'error',
            'Você já está inscrito nesta atividade.'
        );
        return $response->withRedirect($this->container->router->pathFor('volunteer.index'));
    }

    if ($volunteer->vacancies <= 0) {
        $this->container->flash->addMessage('error','Não há mais vagas disponíveis para esta atividade.');

        return $response->withRedirect($this->container->router->pathFor('volunteer.index'));
    }

    VolunteerSubscription::create(['volunteer_id' => $volunteer->id,'user_id' => $user->id]);

    $volunteer->vacancies--;
    $volunteer->save();

    $this->container->flash->addMessage('success','Inscrição realizada com sucesso!');

    return $response->withRedirect($this->container->router->pathFor('volunteer.index'));
    }

    public function myActivities($request, $response) {
    $user = $this->container->auth->user();

    $data = [
        'volunteers' => $user->volunteers()->with(
            'institution',
            'activity',
            'address'
        )->get()
    ];

    return $this->container->view->render(
        $response,
        'volunteer/myactivities.twig',
        $data
    );
}
}