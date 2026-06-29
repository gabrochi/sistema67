<?php

class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();

        $usuarioModel = new UsuarioModel();
        $depModel     = new DepartamentoModel();
        $logModel     = new LogModel();

        $totalUsuarios    = count($usuarioModel->todos());
        $totalDepartamentos = count($depModel->todos());
        $porNivel         = $usuarioModel->contarPorNivel();
        $porDepartamento  = $usuarioModel->contarPorDepartamento();
        $crescimento      = $usuarioModel->crescimentoMensal();
        $logsRecentes     = $logModel->recentes(10);

        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
