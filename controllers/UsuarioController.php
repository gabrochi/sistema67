<?php

class UsuarioController
{
    private UsuarioModel $model;
    private DepartamentoModel $depModel;

    public function __construct()
    {
        $this->model    = new UsuarioModel();
        $this->depModel = new DepartamentoModel();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $filtros = [
            'busca'           => $_GET['busca'] ?? '',
            'nivel'           => $_GET['nivel'] ?? '',
            'departamento_id' => $_GET['departamento_id'] ?? '',
            'ativo'           => $_GET['ativo'] ?? '',
        ];

        $usuarios      = $this->model->todos($filtros);
        $departamentos = $this->depModel->todos();

        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    public function criar(): void
    {
        Auth::requireAdmin();
        $departamentos = $this->depModel->todos();
        $erros = [];
        require_once __DIR__ . '/../views/usuarios/form.php';
    }

    public function salvar(): void
    {
        Auth::requireAdmin();

        $dados = [
            'nome'            => trim($_POST['nome'] ?? ''),
            'email'           => trim($_POST['email'] ?? ''),
            'senha'           => $_POST['senha'] ?? '',
            'nivel'           => $_POST['nivel'] ?? 'operador',
            'departamento_id' => $_POST['departamento_id'] ?? null,
        ];

        $erros = $this->validar($dados, true);

        if (empty($erros)) {
            $dados['foto'] = $this->processarUpload();
            $id = $this->model->criar($dados);

            $log = new LogModel();
            $log->registrar(Session::get('usuario_id'), "Usuário criado: ID $id");

            Session::flash('sucesso', 'Usuário criado com sucesso!');
            header('Location: ' . BASE_URL . '/usuarios');
            exit;
        }

        $departamentos = $this->depModel->todos();
        require_once __DIR__ . '/../views/usuarios/form.php';
    }

    public function editar(int $id): void
    {
        Auth::requireGerente();
        $usuario = $this->model->porId($id);
        if (!$usuario) {
            Session::flash('erro', 'Usuário não encontrado.');
            header('Location: ' . BASE_URL . '/usuarios');
            exit;
        }
        $departamentos = $this->depModel->todos();
        $erros = [];
        require_once __DIR__ . '/../views/usuarios/form.php';
    }

    public function atualizar(int $id): void
    {
        Auth::requireGerente();

        $usuario = $this->model->porId($id);
        if (!$usuario) {
            Session::flash('erro', 'Usuário não encontrado.');
            header('Location: ' . BASE_URL . '/usuarios');
            exit;
        }

        $dados = [
            'nome'            => trim($_POST['nome'] ?? ''),
            'email'           => trim($_POST['email'] ?? ''),
            'senha'           => $_POST['senha'] ?? '',
            'nivel'           => $_POST['nivel'] ?? 'operador',
            'departamento_id' => $_POST['departamento_id'] ?? null,
            'ativo'           => $_POST['ativo'] ?? 1,
        ];

        $erros = $this->validar($dados, false);

        if (empty($erros)) {
            $novaFoto = $this->processarUpload();
            if ($novaFoto) $dados['foto'] = $novaFoto;

            $this->model->atualizar($id, $dados);

            $log = new LogModel();
            $log->registrar(Session::get('usuario_id'), "Usuário atualizado: ID $id");

            Session::flash('sucesso', 'Usuário atualizado com sucesso!');
            header('Location: ' . BASE_URL . '/usuarios');
            exit;
        }

        $departamentos = $this->depModel->todos();
        require_once __DIR__ . '/../views/usuarios/form.php';
    }

    public function deletar(int $id): void
    {
        Auth::requireAdmin();

        $usuario = $this->model->porId($id);
        if ($usuario) {
            $this->model->deletar($id);
            $log = new LogModel();
            $log->registrar(Session::get('usuario_id'), "Usuário deletado: ID $id ({$usuario['email']})");
            Session::flash('sucesso', 'Usuário removido com sucesso!');
        } else {
            Session::flash('erro', 'Usuário não encontrado.');
        }

        header('Location: ' . BASE_URL . '/usuarios');
        exit;
    }

    private function validar(array $dados, bool $novo): array
    {
        $erros = [];
        if (empty($dados['nome']))  $erros[] = 'Nome é obrigatório.';
        if (empty($dados['email'])) $erros[] = 'E-mail é obrigatório.';
        if ($novo && empty($dados['senha'])) $erros[] = 'Senha é obrigatória.';
        if (!empty($dados['senha']) && strlen($dados['senha']) < 6) $erros[] = 'Senha deve ter ao menos 6 caracteres.';
        return $erros;
    }

    private function processarUpload(): ?string
    {
        if (empty($_FILES['foto']['name'])) return null;

        $arquivo = $_FILES['foto'];
        $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $permitidos)) return null;
        if ($arquivo['size'] > MAX_UPLOAD_SIZE) return null;

        $nome = uniqid('foto_') . '.' . $ext;
        $destino = UPLOAD_DIR . $nome;

        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        if (move_uploaded_file($arquivo['tmp_name'], $destino)) return $nome;

        return null;
    }
}
