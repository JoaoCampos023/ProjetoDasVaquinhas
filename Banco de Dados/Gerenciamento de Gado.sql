CREATE DATABASE IF NOT EXISTS gerenciamento_gado;
USE gerenciamento_gado;

-- Tabela de Raças
CREATE TABLE racas (
    id_raca INT AUTO_INCREMENT PRIMARY KEY,
    nome_raca VARCHAR(50) NOT NULL,
    descricao TEXT,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de Animais
CREATE TABLE animais (
    id_animal INT AUTO_INCREMENT PRIMARY KEY,
    brinco INT NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    sexo ENUM('M', 'F') NOT NULL,
    id_raca INT NOT NULL,
    brinco_mae INT,
    brinco_pai INT,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_ultima_atualizacao DATETIME ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_raca) REFERENCES racas(id_raca),
    FOREIGN KEY (brinco_mae) REFERENCES animais(brinco),
    FOREIGN KEY (brinco_pai) REFERENCES animais(brinco),
    CONSTRAINT chk_brinco_mae CHECK (sexo = 'F' OR brinco_mae IS NULL)
);

-- Tabela de Produção de Leite
CREATE TABLE producao_leite (
    id_producao INT AUTO_INCREMENT PRIMARY KEY,
    brinco_animal INT NOT NULL,
    data_producao DATE NOT NULL,
    quantidade_manha DECIMAL(10,2) NOT NULL,
    quantidade_tarde DECIMAL(10,2) NOT NULL,
    total_dia DECIMAL(10,2) GENERATED ALWAYS AS (quantidade_manha + quantidade_tarde) STORED,
    observacoes TEXT,
    data_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (brinco_animal) REFERENCES animais(brinco),
    CONSTRAINT chk_quantidade CHECK (quantidade_manha >= 0 AND quantidade_tarde >= 0)
);

-- Tabela de Histórico de Saúde
CREATE TABLE historico_saude (
    id_registro INT AUTO_INCREMENT PRIMARY KEY,
    brinco_animal INT NOT NULL,
    data_evento DATE NOT NULL,
    tipo_evento ENUM('vacina', 'doenca', 'tratamento', 'outro') NOT NULL,
    descricao TEXT NOT NULL,
    veterinario VARCHAR(100),
    medicamentos TEXT,
    data_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (brinco_animal) REFERENCES animais(brinco)
);

-- Tabela de Usuários do Sistema
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    nivel_acesso ENUM('admin', 'gerente', 'funcionario') DEFAULT 'funcionario',
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    ultimo_login DATETIME
);