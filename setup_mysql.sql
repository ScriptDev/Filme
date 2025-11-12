-- ============================================
-- Script SQL para MySQL Local
-- Sistema de Avaliação de Filmes
-- Execute este arquivo no MySQL (phpMyAdmin ou linha de comando)
-- ============================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS avaliacao_filmes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar o banco de dados
USE avaliacao_filmes;

-- Criar tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    nome VARCHAR(100),
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Criar tabela de filmes
CREATE TABLE IF NOT EXISTS filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    genero VARCHAR(50) NOT NULL,
    nota INT NOT NULL CHECK (nota >= 1 AND nota <= 5),
    usuario_id INT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Criar índices para melhor performance
CREATE INDEX IF NOT EXISTS idx_filmes_genero ON filmes(genero);
CREATE INDEX IF NOT EXISTS idx_filmes_nota ON filmes(nota);
CREATE INDEX IF NOT EXISTS idx_filmes_usuario ON filmes(usuario_id);
CREATE INDEX IF NOT EXISTS idx_filmes_data ON filmes(data_cadastro);

-- Inserir usuário padrão para teste
-- Usuário: admin
-- Senha: admin123
INSERT INTO usuarios (usuario, senha, nome) 
VALUES ('admin', 'admin123', 'Administrador')
ON DUPLICATE KEY UPDATE usuario=usuario;

-- Verificar se as tabelas foram criadas
SELECT 'Tabelas criadas com sucesso!' AS status;
SELECT COUNT(*) AS total_usuarios FROM usuarios;
SELECT COUNT(*) AS total_filmes FROM filmes;

