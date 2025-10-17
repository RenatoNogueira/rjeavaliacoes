-- Migration: Criar tabela de exercícios dos treinos (SQLite)
-- Data: 2024-10-08

-- Remover tabela se existir para recriá-la
DROP TABLE IF EXISTS treino_exercicios;

-- Criar tabela de treino_exercicios
CREATE TABLE treino_exercicios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    treino_id INTEGER NOT NULL,
    exercicio_id INTEGER NOT NULL,
    ordem INTEGER NOT NULL DEFAULT 1, -- Ordem do exercício no treino
    series INTEGER, -- Número de séries
    repeticoes TEXT, -- Repetições (ex: 12, 8-12, até falha)
    peso TEXT, -- Peso usado (ex: 50kg, peso corporal)
    descanso TEXT, -- Tempo de descanso (ex: 60s, 1-2min)
    observacoes TEXT, -- Observações específicas do exercício
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (treino_id) REFERENCES treinos(id) ON DELETE CASCADE,
    FOREIGN KEY (exercicio_id) REFERENCES exercicios(id) ON DELETE RESTRICT
);

-- Criar índices e restrições
CREATE UNIQUE INDEX unique_treino_exercicio_ordem ON treino_exercicios (treino_id, ordem);
CREATE INDEX idx_treino_exercicios_treino_id ON treino_exercicios (treino_id);
CREATE INDEX idx_treino_exercicios_exercicio_id ON treino_exercicios (exercicio_id);
