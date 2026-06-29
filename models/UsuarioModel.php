<?php

class UsuarioModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function todos(array $filtros = []): array
    {
        $sql = "SELECT u.id, u.nome, u.email, u.nivel, u.ativo, u.foto, u.criado_em,
                       d.nome AS departamento
                FROM usuarios u
                LEFT JOIN departamentos d ON u.departamento_id = d.id
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['busca'])) {
            $sql .= " AND (u.nome LIKE :busca OR u.email LIKE :busca)";
            $params[':busca'] = '%' . $filtros['busca'] . '%';
        }

        if (!empty($filtros['nivel'])) {
            $sql .= " AND u.nivel = :nivel";
            $params[':nivel'] = $filtros['nivel'];
        }

        if (!empty($filtros['departamento_id'])) {
            $sql .= " AND u.departamento_id = :departamento_id";
            $params[':departamento_id'] = $filtros['departamento_id'];
        }

        if (isset($filtros['ativo']) && $filtros['ativo'] !== '') {
            $sql .= " AND u.ativo = :ativo";
            $params[':ativo'] = $filtros['ativo'];
        }

        $sql .= " ORDER BY u.criado_em DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function porId(int $id): array|false
    {
        $stmt = $this->db->prepare("
            SELECT u.*, d.nome AS departamento_nome
            FROM usuarios u
            LEFT JOIN departamentos d ON u.departamento_id = d.id
            WHERE u.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function porEmail(string $email): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? AND ativo = 1");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function criar(array $dados): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO usuarios (nome, email, senha, nivel, departamento_id, foto)
            VALUES (:nome, :email, :senha, :nivel, :departamento_id, :foto)
        ");
        $stmt->execute([
            ':nome'            => $dados['nome'],
            ':email'           => $dados['email'],
            ':senha'           => password_hash($dados['senha'], PASSWORD_BCRYPT),
            ':nivel'           => $dados['nivel'] ?? 'operador',
            ':departamento_id' => $dados['departamento_id'] ?: null,
            ':foto'            => $dados['foto'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE usuarios SET nome=:nome, email=:email, nivel=:nivel, departamento_id=:departamento_id, ativo=:ativo";
        if (!empty($dados['foto'])) {
            $sql .= ", foto=:foto";
        }
        if (!empty($dados['senha'])) {
            $sql .= ", senha=:senha";
        }
        $sql .= " WHERE id=:id";

        $params = [
            ':nome'            => $dados['nome'],
            ':email'           => $dados['email'],
            ':nivel'           => $dados['nivel'],
            ':departamento_id' => $dados['departamento_id'] ?: null,
            ':ativo'           => $dados['ativo'] ?? 1,
            ':id'              => $id,
        ];
        if (!empty($dados['foto']))  $params[':foto']  = $dados['foto'];
        if (!empty($dados['senha'])) $params[':senha'] = password_hash($dados['senha'], PASSWORD_BCRYPT);

        return $this->db->prepare($sql)->execute($params);
    }

    public function deletar(int $id): bool
    {
        return $this->db->prepare("DELETE FROM usuarios WHERE id = ?")->execute([$id]);
    }

    public function contarPorNivel(): array
    {
        $stmt = $this->db->query("SELECT nivel, COUNT(*) as total FROM usuarios GROUP BY nivel");
        return $stmt->fetchAll();
    }

    public function contarPorDepartamento(): array
    {
        $stmt = $this->db->query("
            SELECT d.nome, COUNT(u.id) as total
            FROM departamentos d
            LEFT JOIN usuarios u ON u.departamento_id = d.id
            GROUP BY d.id, d.nome
        ");
        return $stmt->fetchAll();
    }

    public function crescimentoMensal(): array
    {
        $stmt = $this->db->query("
            SELECT DATE_FORMAT(criado_em, '%Y-%m') as mes, COUNT(*) as total
            FROM usuarios
            GROUP BY mes
            ORDER BY mes DESC
            LIMIT 6
        ");
        return array_reverse($stmt->fetchAll());
    }
}
