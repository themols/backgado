<?php
use Flight;
use App\Controllers\AuthController;


$authCtrl = new AuthController();

// Login público
Flight::route('POST /login', [$authCtrl, 'login']);

Flight::route('GET /', function () {
    echo 'API (Rotas Públicas)';
});