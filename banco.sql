-- ============================================
-- Banco de Dados: T2TRABALHOROLD
-- Sistema de Login com PHP e MySQLi
-- ============================================

-- Criar e selecionar o banco de dados
CREATE DATABASE IF NOT EXISTS t2trabalhorold
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE t2trabalhorold;

-- ============================================
-- Tabela: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id       INT          NOT NULL AUTO_INCREMENT,
    usuario  VARCHAR(50)  NOT NULL UNIQUE,
    senha    VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Inserir usuários de exemplo
-- As senhas abaixo são geradas com password_hash() do PHP
-- 
-- usuario: admin   | senha: admin123
-- usuario: joao    | senha: joao456
-- ============================================

INSERT INTO usuarios (usuario, senha) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('joao',  '$2y$10$TKh8H1.PfQ0A8bZ/QNbyWeu5dNxSREe/QGQP1yQa0PJzWj3k.I7G');

-- ============================================
-- ATENÇÃO: Para gerar senhas corretas no PHP,
-- use o comando abaixo e substitua o hash acima:
--
-- echo password_hash("sua_senha", PASSWORD_DEFAULT);
-- ============================================
