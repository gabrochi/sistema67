<?php

class Auth
{
    public static function requireLogin(): void
    {
        Session::start();
        if (!Session::isLogged()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!Session::isAdmin()) {
            Session::flash('erro', 'Acesso negado. Apenas administradores.');
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
    }

    public static function requireGerente(): void
    {
        self::requireLogin();
        if (!Session::isGerente()) {
            Session::flash('erro', 'Acesso negado. Permissão insuficiente.');
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
    }
}
