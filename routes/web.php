<?php

function getUri(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    if ($base !== '' && str_starts_with($uri, $base)) {
        $uri = substr($uri, strlen($base));
    }
    return trim($uri, '/') ?: '/';
}

function route(): void
{
    $uri    = getUri();
    $method = $_SERVER['REQUEST_METHOD'];
    $seg    = explode('/', $uri);

    $r0 = $seg[0] ?? '';
    $r1 = $seg[1] ?? '';
    $r2 = $seg[2] ?? '';

    // ID vem em seg[2] para rotas tipo /usuarios/editar/2
    // ou em seg[1] para rotas tipo /usuarios/2
    $id = isset($seg[2]) && is_numeric($seg[2]) ? (int)$seg[2]
        : (isset($seg[1]) && is_numeric($seg[1]) ? (int)$seg[1] : null);

    // Auth
    if ($uri === '/' || $r0 === 'login') {
        $c = new AuthController();
        $method === 'POST' ? $c->login() : $c->loginForm();
        return;
    }
    if ($r0 === 'logout') { (new AuthController())->logout(); return; }

    // Dashboard
    if ($r0 === 'dashboard') { (new DashboardController())->index(); return; }

    // Usuários
    if ($r0 === 'usuarios') {
        $c = new UsuarioController();
        if ($r1 === 'criar')                             { $c->criar(); return; }
        if ($r1 === 'salvar' && $method === 'POST')      { $c->salvar(); return; }
        if ($r1 === 'editar' && $id)                     { $c->editar($id); return; }
        if ($r1 === 'atualizar' && $method === 'POST' && $id) { $c->atualizar($id); return; }
        if ($r1 === 'deletar' && $id)                    { $c->deletar($id); return; }
        $c->index(); return;
    }

    // Departamentos
    if ($r0 === 'departamentos') {
        $c = new DepartamentoController();
        if ($r1 === 'salvar' && $method === 'POST')  { $c->salvar(); return; }
        if ($r1 === 'deletar' && $id)                { $c->deletar($id); return; }
        $c->index(); return;
    }

    // 404
    http_response_code(404);
    echo '<h1>404 - Página não encontrada</h1>';
}