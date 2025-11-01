-- Script SQL para criar o banco de dados da Mini Loja
-- Executar no phpMyAdmin do InfinityFree

-- Tabela de usuários (cadastro)
CREATE TABLE `cadastro` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `sobrenome` VARCHAR(100) NOT NULL,
    `telefone` VARCHAR(20),
    `data_nascimento` DATE,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `senha` VARCHAR(255) NOT NULL,
    `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de produtos
CREATE TABLE `produtos` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `codigo` VARCHAR(50) NOT NULL UNIQUE,
    `nome` VARCHAR(255) NOT NULL,
    `descricao` TEXT,
    `marca` VARCHAR(100),
    `preco` DECIMAL(10,2) NOT NULL,
    `preco_promocional` DECIMAL(10,2),
    `estoque` INT NOT NULL DEFAULT 0,
    `imagem_url` VARCHAR(255),
    `ativo` BOOLEAN DEFAULT TRUE,
    `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_codigo` (`codigo`),
    INDEX `idx_ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de pedidos
CREATE TABLE `pedidos` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `usuario_id` INT NOT NULL,
    `status` ENUM('pendente', 'aprovado', 'cancelado', 'em_processamento', 'enviado', 'entregue') NOT NULL DEFAULT 'pendente',
    `valor_total` DECIMAL(10,2) NOT NULL,
    `metodo_pagamento` VARCHAR(50) NOT NULL,
    `parcelas` INT DEFAULT 1,
    `data_pedido` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `cadastro`(`id`),
    INDEX `idx_usuario` (`usuario_id`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de itens do pedido
CREATE TABLE `pedido_itens` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `pedido_id` INT NOT NULL,
    `produto_id` INT NOT NULL,
    `quantidade` INT NOT NULL,
    `preco_unitario` DECIMAL(10,2) NOT NULL,
    `subtotal` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`pedido_id`) REFERENCES `pedidos`(`id`),
    FOREIGN KEY (`produto_id`) REFERENCES `produtos`(`id`),
    INDEX `idx_pedido` (`pedido_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir produtos iniciais (placas de vídeo)
INSERT INTO `produtos` 
(`codigo`, `nome`, `descricao`, `marca`, `preco`, `estoque`, `imagem_url`) 
VALUES 
('GPU-RTX4090', 'GeForce RTX 4090 24GB GDDR6X', 'Placa de vídeo topo de linha para gaming em 4K', 'NVIDIA', 11999.90, 5, 'img/rtx4090.jpg'),
('GPU-RX7900XT', 'Radeon RX 7900 XT 20GB GDDR6', 'Alto desempenho para jogos em 4K e Ray Tracing', 'AMD', 8999.90, 8, 'img/rx7900xt.jpg'),
('GPU-RTX4070', 'GeForce RTX 4070 12GB GDDR6X', 'Ótimo custo-benefício para gaming em 1440p', 'NVIDIA', 4299.90, 12, 'img/rtx4070.jpg');