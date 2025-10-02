<?php
namespace App\Controllers;

use Flight;
use App\Database\Models\User;
use App\Config\Jwt;

class AuthController
{
    public function login()
    {
        $data = Flight::request()->data->getData();

        if (!isset($data['email']) || !isset($data['password'])) {
            Flight::json(['error'=>'Email e senha obrigatórios'], 422);
            return;
        }

        $user = User::where('email', $data['email'])->first();
        if (!$user || !password_verify($data['password'], $user->password)) {
            Flight::json(['error'=>'Credenciais inválidas'], 401);
            return;
        }

        $token = Jwt::encode(['user_id'=>$user->id]);
        Flight::json(['token'=>$token, 'user'=>$user]);
    }

    // Opcional: rota para testar token
    public function me()
    {
        $user = Flight::get('user'); // setado pelo middleware JWT
        Flight::json($user);
    }
}
