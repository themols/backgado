<?php
namespace App\Controllers;

use App\Database\Models\User;
use App\Config\Validator;
use Flight;

class UserController
{
    protected $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    // Listar usuários
    public function index()
    {
        Flight::json(User::all());
    }

    // Criar usuário
    public function store()
    {
        $data = Flight::request()->data->getData();

        if (!$this->validator->validate($data, [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:6'
        ])) {
            Flight::json(['errors' => $this->validator->errors()], 422);
            return;
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT)
        ]);

        Flight::json($user, 201);
    }

    // Mostrar usuário
    public function show($id)
    {
        $user = User::find($id);
        if (!$user) Flight::halt(404, json_encode(['error' => 'User not found']));
        Flight::json($user);
    }

    // Atualizar usuário
    public function update($id)
    {
        $user = User::find($id);
        if (!$user) Flight::halt(404, json_encode(['error' => 'User not found']));

        $data = Flight::request()->data->getData();

        if (!$this->validator->validate($data, [
            'name' => 'min:3',
            'email' => 'email'
        ])) {
            Flight::json(['errors' => $this->validator->errors()], 422);
            return;
        }

        $user->update($data);
        Flight::json($user);
    }

    // Deletar usuário
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) Flight::halt(404, json_encode(['error' => 'User not found']));
        $user->delete();
        Flight::json(['message' => 'User deleted']);
    }
}
