<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Models\User;

class UserController extends BaseController
{
    public function index(Request $request, Response $response, array $args): Response
    {
        $data = ['message' => 'Hello from index'];
        return $this->json($response, $data);
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $user = User::find($args['id']);

        if (!$user) {
            return $this->error($response, 'User not found', 404);
        }

        return $this->json($response, $user);
    }
}