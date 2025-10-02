<?php
use Flight;
use App\Controllers\UserController;
use App\Controllers\RoleController;
use App\Controllers\PermissionController;
use App\Controllers\AuthController;
use App\Config\Jwt;

// Instanciando controllers
$userCtrl = new UserController();
$roleCtrl = new RoleController();
$permCtrl = new PermissionController();
$authCtrl = new AuthController();



// Middleware JWT
Flight::before('start', function(&$params, &$output) {
    $url = Flight::request()->url;

    // protege rotas que começam com /auth
    if (str_starts_with($url, '/auth')) {
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            Flight::halt(401, json_encode(['error'=>'Token ausente']));
        }

        $token = str_replace('Bearer ', '', $headers['Authorization']);
        $decoded = Jwt::decode($token);

        if (!$decoded) {
            Flight::halt(401, json_encode(['error'=>'Token inválido ou expirado']));
        }

        // seta usuário autenticado
        $user = \App\Models\User::find($decoded->user_id);
        if (!$user) Flight::halt(401, json_encode(['error'=>'Usuário não encontrado']));
        Flight::set('user', $user);
    }
});

// Rotas Users
Flight::route('GET /auth/users', [$userCtrl, 'index']);
Flight::route('POST /auth/users', [$userCtrl, 'store']);
Flight::route('GET /auth/users/@id', [$userCtrl, 'show']);
Flight::route('PUT /auth/users/@id', [$userCtrl, 'update']);
Flight::route('DELETE /auth/users/@id', [$userCtrl, 'destroy']);

// Rotas Roles
Flight::route('GET /auth/roles', [$roleCtrl, 'index']);
Flight::route('POST /auth/roles', [$roleCtrl, 'store']);
Flight::route('GET /auth/roles/@id', [$roleCtrl, 'show']);
Flight::route('PUT /auth/roles/@id', [$roleCtrl, 'update']);
Flight::route('DELETE /auth/roles/@id', [$roleCtrl, 'destroy']);

// Rotas Permissions
Flight::route('GET /auth/permissions', [$permCtrl, 'index']);
Flight::route('POST /auth/permissions', [$permCtrl, 'store']);
Flight::route('GET /auth/permissions/@id', [$permCtrl, 'show']);
Flight::route('PUT /auth/permissions/@id', [$permCtrl, 'update']);
Flight::route('DELETE /auth/permissions/@id', [$permCtrl, 'destroy']);
