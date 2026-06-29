<?php

class AuthController
{
    public function loginForm(): void
    {
        if (Session::isLogged()) {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($email) || empty($senha)) {
            Session::flash('erro', 'Preencha e-mail e senha.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $model = new UsuarioModel();
        $usuario = $model->porEmail($email);

        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            Session::flash('erro', 'E-mail ou senha incorretos.');
            $log = new LogModel();
            $log->registrar(null, "Login falhou: $email");
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        Session::login($usuario);

        $log = new LogModel();
        $log->registrar($usuario['id'], 'Login realizado');

        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }

    public function logout(): void
    {
        $log = new LogModel();
        $log->registrar(Session::get('usuario_id'), 'Logout realizado');

        Session::destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
