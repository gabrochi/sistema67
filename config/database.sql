-- ============================================
-- SISTEMA CORPORATIVO DE GESTÃO DE USUÁRIOS
-- ============================================

CREATE DATABASE IF NOT EXISTS sistema_corporativo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistema_corporativo;

-- Tabela de departamentos
CREATE TABLE IF NOT EXISTS departamentos (
    id         INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100)    NOT NULL,
    descricao  TEXT,
    criado_em  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de usuários com níveis e foto
CREATE TABLE IF NOT EXISTS usuarios (
    id              INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(100)    NOT NULL,
    email           VARCHAR(150)    NOT NULL UNIQUE,
    senha           VARCHAR(255)    NOT NULL,
    nivel           ENUM('admin','gerente','operador') NOT NULL DEFAULT 'operador',
    departamento_id INT UNSIGNED    NULL,
    foto            VARCHAR(255)    NULL,
    ativo           TINYINT(1)      NOT NULL DEFAULT 1,
    criado_em       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (departamento_id) REFERENCES departamentos(id) ON DELETE SET NULL
);

-- Tabela de logs de acesso
CREATE TABLE IF NOT EXISTS logs_acesso (
    id         INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED    NULL,
    acao       VARCHAR(100)    NOT NULL,
    ip         VARCHAR(45)     NOT NULL,
    criado_em  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Dados iniciais - departamentos
INSERT INTO departamentos (nome, descricao) VALUES
    ('TI', 'Tecnologia da Informação'),
    ('RH', 'Recursos Humanos'),
    ('Financeiro', 'Gestão Financeira'),
    ('Operações', 'Operações e Logística');

-- Dados iniciais - usuários (senha: admin123)
INSERT INTO usuarios (nome, email, senha, nivel, departamento_id) VALUES
    ('Administrador', 'admin@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
    ('João Gerente', 'joao@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gerente', 2),
    ('Maria Operadora', 'maria@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operador', 3),
    ('Carlos Silva', 'carlos@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operador', 4),
    ('Ana Costa', 'ana@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gerente', 1);
