<?php

class DepartamentoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function todos(): array
    {
        return $this->db->query("SELECT * FROM departamentos ORDER BY nome")->fetchAll();
    }

    public function porId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM departamentos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function criar(array $dados): int
    {
        $stmt = $this->db->prepare("INSERT INTO departamentos (nome, descricao) VALUES (:nome, :descricao)");
        $stmt->execute([':nome' => $dados['nome'], ':descricao' => $dados['descricao'] ?? null]);
        return (int) $this->db->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool
    {
        $stmt = $this->db->prepare("UPDATE departamentos SET nome=:nome, descricao=:descricao WHERE id=:id");
        return $stmt->execute([':nome' => $dados['nome'], ':descricao' => $dados['descricao'] ?? null, ':id' => $id]);
    }

    public function deletar(int $id): bool
    {
        return $this->db->prepare("DELETE FROM departamentos WHERE id = ?")->execute([$id]);
    }
}
