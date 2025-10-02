<?php
require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/router/public.php';
require __DIR__ . '/app/router/auth.php';

Flight::start();
