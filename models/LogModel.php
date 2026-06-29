<?php

class LogModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    public function registrar(int|null $usuario_id, string $acao): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt = $this->db->prepare("INSERT INTO logs_acesso (usuario_id, acao, ip) VALUES (?, ?, ?)");
        $stmt->execute([$usuario_id, $acao, $ip]);
    }

    public function recentes(int $limite = 20): array
    {
        $stmt = $this->db->prepare("
            SELECT l.*, u.nome AS usuario_nome
            FROM logs_acesso l
            LEFT JOIN usuarios u ON l.usuario_id = u.id
            ORDER BY l.criado_em DESC
            LIMIT ?
        ");
        $stmt->execute([$limite]);
        return $stmt->fetchAll();
    }
}
