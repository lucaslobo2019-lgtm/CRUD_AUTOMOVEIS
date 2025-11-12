-- Cria o banco de dados
CREATE DATABASE IF NOT EXISTS crud_automoveis_db
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE crud_automoveis_db;

-- ===============================
-- TABELA: categorias
-- ===============================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insere categorias iniciais
INSERT INTO categorias (nome) VALUES
('Sedan'),
('SUV'),
('Hatch'),
('Picape'),
('Esportivo');

-- ===============================
-- TABELA: automoveis
-- ===============================
CREATE TABLE IF NOT EXISTS automoveis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    categoria_id INT NULL,
    CONSTRAINT fk_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insere automóveis de exemplo
INSERT INTO automoveis (nome, descricao, preco, categoria_id) VALUES
('Toyota Corolla', 'Sedan confortável e econômico.', 135000.00, 1),
('Jeep Compass', 'SUV com tração 4x4 e tecnologia embarcada.', 185000.00, 2),
('Volkswagen Gol', 'Hatch tradicional, ótimo para uso urbano.', 72000.00, 3),
('Chevrolet S10', 'Picape robusta para trabalho e lazer.', 210000.00, 4),
('Porsche 911', 'Esportivo de alta performance.', 890000.00, 5);
