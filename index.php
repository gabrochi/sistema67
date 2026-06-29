<?php

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/Session.php';
require_once __DIR__ . '/middleware/Auth.php';
require_once __DIR__ . '/models/UsuarioModel.php';
require_once __DIR__ . '/models/DepartamentoModel.php';
require_once __DIR__ . '/models/LogModel.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/UsuarioController.php';
require_once __DIR__ . '/controllers/DepartamentoController.php';
require_once __DIR__ . '/routes/web.php';

Session::start();
route();
