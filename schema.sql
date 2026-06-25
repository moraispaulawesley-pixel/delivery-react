CREATE DATABASE IF NOT EXISTS barbearia_agendamento CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barbearia_agendamento;

CREATE TABLE IF NOT EXISTS servicos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(191) NOT NULL,
  descricao TEXT NULL,
  duracao_min INT UNSIGNED NOT NULL DEFAULT 30,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categorias_servicos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(191) NOT NULL,
  descricao TEXT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS servico_categoria (
  servico_id INT UNSIGNED NOT NULL,
  categoria_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (servico_id, categoria_id),
  CONSTRAINT fk_servico_categoria_servico FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_servico_categoria_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_servicos(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS funcionarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(191) NOT NULL,
  email VARCHAR(191) NULL,
  telefone VARCHAR(50) NULL,
  cargo VARCHAR(100) NOT NULL DEFAULT 'Barbeiro',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS servico_funcionario (
  servico_id INT UNSIGNED NOT NULL,
  funcionario_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (servico_id, funcionario_id),
  CONSTRAINT fk_servico_funcionario_servico FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_servico_funcionario_funcionario FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clientes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(191) NOT NULL,
  email VARCHAR(191) NULL,
  telefone VARCHAR(50) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS horarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  data DATE NOT NULL,
  horario TIME NOT NULL,
  disponivel TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_data_horario (data, horario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS agendamentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  servico_id INT UNSIGNED NULL,
  horario_id INT UNSIGNED NOT NULL,
  cliente_id INT UNSIGNED NULL,
  cliente_nome VARCHAR(191) NOT NULL,
  cliente_email VARCHAR(191) NULL,
  cliente_telefone VARCHAR(50) NULL,
  status ENUM('pendente','concluido','cancelado') NOT NULL DEFAULT 'pendente',
  observacoes TEXT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  concluido_em DATETIME NULL,
  cancelado_em DATETIME NULL,
  CONSTRAINT fk_agendamento_servico FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_agendamento_horario FOREIGN KEY (horario_id) REFERENCES horarios(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_agendamento_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pagamentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  agendamento_id INT UNSIGNED NOT NULL,
  tipo ENUM('dinheiro','cartao','pix','transferencia') NOT NULL DEFAULT 'dinheiro',
  valor DECIMAL(10,2) NOT NULL,
  status ENUM('pendente','pago','estornado') NOT NULL DEFAULT 'pendente',
  pago_em DATETIME NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pagamento_agendamento FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS produtos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(191) NOT NULL,
  descricao TEXT NULL,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  estoque INT UNSIGNED NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS feedbacks (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  agendamento_id INT UNSIGNED NOT NULL,
  nota TINYINT UNSIGNED NOT NULL DEFAULT 5,
  comentario TEXT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_feedback_agendamento FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(191) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nome VARCHAR(191) NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO servicos (nome, descricao, duracao_min, preco) VALUES
('Corte masculino', 'Corte tradicional com acabamento', 45, 45.00),
('Barba', 'Barba completa com óleo e finalização', 30, 30.00),
('Corte infantil', 'Corte para crianças com atenção especial', 35, 35.00);

INSERT IGNORE INTO categorias_servicos (nome, descricao) VALUES
('Corte', 'Serviços de corte de cabelo'),
('Barba', 'Serviços de barba e rosto'),
('Tratamento', 'Tratamentos especiais de cabelo e barba');

INSERT IGNORE INTO funcionarios (nome, email, telefone, cargo) VALUES
('Lucas', 'lucas@barbearia.local', '11999990001', 'Barbeiro Senior'),
('Pedro', 'pedro@barbearia.local', '11999990002', 'Barbeiro Junior');

INSERT IGNORE INTO produtos (nome, descricao, preco, estoque) VALUES
('Pomada modeladora', 'Pomada para acabamento e fixação', 25.90, 30),
('Óleo para barba', 'Óleo hidratante para barba', 32.50, 20);

INSERT IGNORE INTO clientes (nome, email, telefone) VALUES
('João Silva', 'joao@exemplo.com', '11988887777');

INSERT IGNORE INTO admin_users (email, password_hash, nome) VALUES
('admin@barbearia.local', '$2y$12$6jKllP5hZPQJwG4iWG.tce404dyTk8wfAhPRjxFrnGa.98aOg59wq', 'Administrador');

INSERT IGNORE INTO servico_categoria (servico_id, categoria_id) VALUES
(1, 1),
(2, 2),
(3, 1);

INSERT IGNORE INTO servico_funcionario (servico_id, funcionario_id) VALUES
(1, 1),
(2, 1),
(3, 2);


