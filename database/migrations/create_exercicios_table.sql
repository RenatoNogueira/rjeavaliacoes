-- Migration: Criar tabela de exercícios (SQLite)
-- Data: 2024-10-08

-- Primeiro, remover tabela se existir para recriá-la
DROP TABLE IF EXISTS exercicios;

-- Criar tabela de exercícios
CREATE TABLE exercicios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    exercise_id TEXT UNIQUE NOT NULL, -- ID único do exercício do JSON
    nome TEXT NOT NULL, -- Nome do exercício
    forca TEXT, -- Tipo de força (push, pull, static)
    nivel TEXT, -- Nível de dificuldade (iniciante, intermediario, avancado)
    mecanica TEXT, -- Tipo de mecânica (composto, isolado)
    equipamento TEXT, -- Equipamento necessário
    musculos_primarios TEXT, -- JSON: Músculos primários trabalhados
    musculos_secundarios TEXT, -- JSON: Músculos secundários trabalhados
    instrucoes TEXT, -- JSON: Instruções passo a passo
    categoria TEXT, -- Categoria do exercício (força, alongamento, cardio)
    imagens TEXT, -- JSON: URLs das imagens do exercício
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Criar índices para performance
CREATE INDEX idx_exercicios_categoria ON exercicios (categoria);
CREATE INDEX idx_exercicios_nivel ON exercicios (nivel);
CREATE INDEX idx_exercicios_equipamento ON exercicios (equipamento);
CREATE INDEX idx_exercicios_nome ON exercicios (nome);
