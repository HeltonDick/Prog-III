<?php

namespace App\Controllers;

use App\Models\Post;
use Respect\Validation\Validator as v;

class PostController extends Controller {
    public function create($request, $response) {
        if($request->isGet()) {
            return $this->container->view->render($response, 'post/create.twig');
        }

        $validation = $this->container->validator->validate($request, [
            'tittle' => v::notEmpty()->length(3, 255),
            'description' => v::notEmpty()
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Prenencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('post.create'));
        }

        Post::create([
            'tittle' => $request->getParam('tittle'),
            'description' => $request->getParam('description'),
            'published' => $request->getParam('published') == '0'? false : true,
            'user_id' => $this->container->auth->user()->id
        ]);

        $this->container->flash->addMessage('success', 'Post criado com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('post.create'));
    }

    public function edit($request, $response, $param) {
        $data = [
            'post' => Post::find($param['id'])
        ];

        return $this->container->view->render($response, 'post/edit.twig', $data);
    }

    public function update($request, $response, $param) {
        $post = Post::find($param['id']);

        $validation = $this->container->validator->validate($request, [
            'tittle' => v::notEmpty()->length(3, 255),
            'description' => v::notEmpty()
        ]);

        if ($validation->failed()) {
            $this->container->flash->addMessage('error', 'Preencha todos os campos corretamente!');
            return $response->withRedirect($this->container->router->pathFor('post.edit'));
        }    

        $post->tittle =  $request->getParam('tittle');
        $post->description = $request->getParam('description');
        $post->published = $request->getParam('published');
        $post->save();

        $this->container->flash->addMessage('success', 'Post editado com sucesso!');
        return $response->withRedirect($this->container->router->pathFor('post.edit', ['id' => $post->id]));
    }

    public function delete($request, $response, $param) {
        $post = Post::find($request->getParam('id'));

        if($post){
            $post->delete();
            $this->container->flash->addMessage('success', 'Post excluido com sucesso');
        }else{
             $this->container->flash->addMessage('error', 'Post não pode ser excluido');
        }

        return $response->withRedirect($this->container->router->pathFor('home'));
    }
}