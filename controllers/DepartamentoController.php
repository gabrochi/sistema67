<?php

class DepartamentoController
{
    private DepartamentoModel $model;

    public function __construct()
    {
        $this->model = new DepartamentoModel();
    }

    public function index(): void
    {
        Auth::requireGerente();
        $departamentos = $this->model->todos();
        require_once __DIR__ . '/../views/admin/departamentos.php';
    }

    public function salvar(): void
    {
        Auth::requireAdmin();
        $dados = ['nome' => trim($_POST['nome'] ?? ''), 'descricao' => trim($_POST['descricao'] ?? '')];

        if (empty($dados['nome'])) {
            Session::flash('erro', 'Nome do departamento é obrigatório.');
        } else {
            $id = isset($_POST['id']) && $_POST['id'] ? (int)$_POST['id'] : null;
            if ($id) {
                $this->model->atualizar($id, $dados);
                Session::flash('sucesso', 'Departamento atualizado!');
            } else {
                $this->model->criar($dados);
                Session::flash('sucesso', 'Departamento criado!');
            }
        }

        header('Location: ' . BASE_URL . '/departamentos');
        exit;
    }

    public function deletar(int $id): void
    {
        Auth::requireAdmin();
        $this->model->deletar($id);
        Session::flash('sucesso', 'Departamento removido!');
        header('Location: ' . BASE_URL . '/departamentos');
        exit;
    }
}
