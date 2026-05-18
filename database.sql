-- =========================================
-- SISTEMA DE GESTÃO AGRÍCOLA
-- Script SQL Completo
-- =========================================

CREATE DATABASE IF NOT EXISTS gestao_agricola;
USE gestao_agricola;

-- =========================================
-- TABELA DE USUÁRIOS
-- =========================================

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    nivel ENUM('Administrador','Funcionario') DEFAULT 'Funcionario',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABELA DE AGRICULTORES
-- =========================================

CREATE TABLE agricultores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(100),
    endereco TEXT,
    provincia VARCHAR(100),
    municipio VARCHAR(100),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABELA DE CULTURAS
-- =========================================

CREATE TABLE culturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    tipo VARCHAR(100),
    area_plantada DECIMAL(10,2),
    data_plantio DATE,
    previsao_colheita DATE,
    estado ENUM('Plantado','Crescimento','Colhido') DEFAULT 'Plantado',
    agricultor_id INT,
    
    FOREIGN KEY (agricultor_id)
    REFERENCES agricultores(id)
    ON DELETE CASCADE
);

-- =========================================
-- TABELA DE PRODUÇÃO
-- =========================================

CREATE TABLE producao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cultura_id INT NOT NULL,
    quantidade_colhida DECIMAL(10,2),
    unidade VARCHAR(20) DEFAULT 'Kg',
    data_colheita DATE,
    perdas DECIMAL(10,2) DEFAULT 0,
    observacoes TEXT,

    FOREIGN KEY (cultura_id)
    REFERENCES culturas(id)
    ON DELETE CASCADE
);

-- =========================================
-- TABELA DE ESTOQUE
-- =========================================

CREATE TABLE estoque (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto VARCHAR(100) NOT NULL,
    categoria VARCHAR(100),
    quantidade DECIMAL(10,2),
    unidade VARCHAR(20),
    preco_unitario DECIMAL(10,2),
    data_entrada DATE,
    validade DATE,
    fornecedor VARCHAR(100)
);

-- =========================================
-- TABELA DE MOVIMENTAÇÃO DE ESTOQUE
-- =========================================

CREATE TABLE movimentacao_estoque (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estoque_id INT,
    tipo ENUM('Entrada','Saida') NOT NULL,
    quantidade DECIMAL(10,2),
    data_movimentacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    observacao TEXT,

    FOREIGN KEY (estoque_id)
    REFERENCES estoque(id)
    ON DELETE CASCADE
);

-- =========================================
-- TABELA DE CLIENTES
-- =========================================

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(100),
    endereco TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABELA DE VENDAS
-- =========================================

CREATE TABLE vendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    data_venda TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    valor_total DECIMAL(10,2),
    metodo_pagamento VARCHAR(50),
    status_pagamento ENUM('Pago','Pendente') DEFAULT 'Pendente',

    FOREIGN KEY (cliente_id)
    REFERENCES clientes(id)
    ON DELETE SET NULL
);

-- =========================================
-- TABELA DE ITENS DE VENDA
-- =========================================

CREATE TABLE itens_venda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venda_id INT,
    produto VARCHAR(100),
    quantidade DECIMAL(10,2),
    preco DECIMAL(10,2),
    subtotal DECIMAL(10,2),

    FOREIGN KEY (venda_id)
    REFERENCES vendas(id)
    ON DELETE CASCADE
);

-- =========================================
-- TABELA FINANCEIRA
-- =========================================

CREATE TABLE financeiro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('Receita','Despesa') NOT NULL,
    descricao VARCHAR(255),
    valor DECIMAL(10,2),
    categoria VARCHAR(100),
    data_lancamento DATE,
    observacao TEXT
);

-- =========================================
-- TABELA DE RELATÓRIOS
-- =========================================

CREATE TABLE relatorios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_relatorio VARCHAR(100),
    descricao TEXT,
    data_geracao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TABELA DE LOGS DO SISTEMA
-- =========================================

CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    acao VARCHAR(255),
    data_acao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (usuario_id)
    REFERENCES usuarios(id)
    ON DELETE SET NULL
);

-- =========================================
-- INSERIR USUÁRIO ADMINISTRADOR
-- Senha: admin123
-- =========================================

INSERT INTO usuarios (
    nome,
    email,
    senha,
    nivel
) VALUES (
    'Administrador',
    'admin@agricola.com',
    '$2y$10$wHnQn8G4l0W4sV2wq4g7xewkQ1s9h2f2Wz2mJQj4g8mYt6yR8sW1K',
    'Administrador'
);

-- =========================================
-- INSERIR DADOS DE EXEMPLO
-- =========================================

INSERT INTO agricultores (
    nome,
    telefone,
    email,
    endereco,
    provincia,
    municipio
) VALUES
(
    'João Manuel',
    '923000111',
    'joao@gmail.com',
    'Bairro Central',
    'Huambo',
    'Caála'
),
(
    'Maria Pedro',
    '924000222',
    'maria@gmail.com',
    'Bairro Verde',
    'Benguela',
    'Lobito'
);

-- =========================================
-- CULTURAS DE EXEMPLO
-- =========================================

INSERT INTO culturas (
    nome,
    tipo,
    area_plantada,
    data_plantio,
    previsao_colheita,
    estado,
    agricultor_id
) VALUES
(
    'Milho',
    'Cereal',
    5.50,
    '2026-01-10',
    '2026-05-20',
    'Crescimento',
    1
),
(
    'Tomate',
    'Hortícola',
    2.00,
    '2026-02-01',
    '2026-04-30',
    'Plantado',
    2
);

-- =========================================
-- ESTOQUE DE EXEMPLO
-- =========================================

INSERT INTO estoque (
    produto,
    categoria,
    quantidade,
    unidade,
    preco_unitario,
    data_entrada,
    validade,
    fornecedor
) VALUES
(
    'Fertilizante NPK',
    'Fertilizante',
    100,
    'Kg',
    1500,
    '2026-01-15',
    '2027-01-15',
    'Agro Angola'
),
(
    'Sementes de Milho',
    'Sementes',
    50,
    'Kg',
    2000,
    '2026-01-20',
    '2027-01-20',
    'Campo Verde'
);

-- =========================================
-- FINANCEIRO DE EXEMPLO
-- =========================================

INSERT INTO financeiro (
    tipo,
    descricao,
    valor,
    categoria,
    data_lancamento
) VALUES
(
    'Receita',
    'Venda de milho',
    500000,
    'Vendas',
    '2026-05-10'
),
(
    'Despesa',
    'Compra de fertilizantes',
    120000,
    'Insumos',
    '2026-05-12'
);

-- =========================================
-- FIM DO SCRIPT
-- =========================================