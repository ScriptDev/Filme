-- ============================================
-- Script SQL para criar as tabelas no Supabase
-- Sistema de Avaliação de Filmes
-- ============================================

-- Criar tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id SERIAL PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    nome VARCHAR(100),
    data_criacao TIMESTAMP DEFAULT NOW()
);

-- Criar tabela de filmes
CREATE TABLE IF NOT EXISTS filmes (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    genero VARCHAR(50) NOT NULL,
    nota INTEGER NOT NULL CHECK (nota >= 1 AND nota <= 5),
    usuario_id INTEGER REFERENCES usuarios(id) ON DELETE CASCADE,
    data_cadastro TIMESTAMP DEFAULT NOW()
);

-- Criar índices para melhor performance
CREATE INDEX IF NOT EXISTS idx_filmes_genero ON filmes(genero);
CREATE INDEX IF NOT EXISTS idx_filmes_nota ON filmes(nota);
CREATE INDEX IF NOT EXISTS idx_filmes_usuario ON filmes(usuario_id);
CREATE INDEX IF NOT EXISTS idx_filmes_data ON filmes(data_cadastro);

-- Inserir usuário padrão para teste
-- Usuário: admin
-- Senha: admin123
-- NOTA: Em produção, use password_hash() do PHP para hash de senhas
INSERT INTO usuarios (usuario, senha, nome) 
VALUES ('admin', 'admin123', 'Administrador')
ON CONFLICT (usuario) DO NOTHING;

-- Comentários sobre a estrutura:
-- - usuarios: Armazena informações dos usuários do sistema
-- - filmes: Armazena os filmes cadastrados com suas avaliações
-- - A nota é validada para estar entre 1 e 5 (CHECK constraint)
-- - usuario_id referencia a tabela usuarios (chave estrangeira)
-- - Índices criados para otimizar consultas por gênero, nota e data

