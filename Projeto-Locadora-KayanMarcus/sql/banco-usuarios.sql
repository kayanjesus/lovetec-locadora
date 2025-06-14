-- Criação do banco de dados
CREATE DATABASE locadora;
USE locadora;

-- DROP DATABASE locadora;

-- Tabela Locadora (corrigida)
CREATE TABLE Locadora (
    cod_locadora INT PRIMARY KEY auto_increment,
    nome VARCHAR(100) NOT NULL,
    cnpj CHAR(14) NOT NULL,
    endereco VARCHAR(200) NOT NULL,
    ddd INT NOT NULL,
    telefone VARCHAR(15) NOT NULL
);


-- Tabela Endereco_cliente
CREATE TABLE Endereco_cliente (
    cod_endereco INT PRIMARY KEY auto_increment,
    endereco VARCHAR(200) NOT NULL,
    principal BOOLEAN NOT NULL
);

-- Tabela Tel_cliente
CREATE TABLE Tel_cliente (
    cod_telcliente INT PRIMARY KEY AUTO_INCREMENT,
    ddd INT NOT NULL,
    telefone VARCHAR(15) NOT NULL
);

-- Tabela Usuario
CREATE TABLE Usuario (
    cod_usuario INT PRIMARY KEY auto_increment,
    email VARCHAR(150) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    senha VARCHAR(255) NOT NULL,
    nivel INT(1) UNSIGNED NOT NULL DEFAULT "1"
);

-- Tabela Cliente
CREATE TABLE cliente (
    cod_cliente INT PRIMARY KEY auto_increment,
    cod_endereco INT,
    cod_telcliente INT,
    cod_usuario INT,
    nome VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    cnh CHAR(11) NOT NULL,
    FOREIGN KEY (cod_endereco) REFERENCES Endereco_cliente(cod_endereco),
    FOREIGN KEY (cod_telcliente) REFERENCES Tel_cliente(cod_telcliente),
    FOREIGN KEY (cod_usuario) REFERENCES Usuario(cod_usuario)
);

-- Tabela Veiculo
CREATE TABLE veiculo (
    cod_veiculo INT PRIMARY KEY auto_increment,
    cod_locadora INT,
    nome VARCHAR(100) NOT NULL,
    placa CHAR(7) NOT NULL,
    valor_diaria DECIMAL(10, 2) NOT NULL,
    ano_fabricacao YEAR NOT NULL,
    cor VARCHAR(50),
    modelo VARCHAR(50),
    FOREIGN KEY (cod_locadora) REFERENCES Locadora(cod_locadora)
);

-- Tabela Locacao
CREATE TABLE locacao (
    cod_locacao INT PRIMARY KEY auto_increment,
    cod_veiculo INT,
    cod_cliente INT,
    data_locacao DATE NOT NULL,
    data_devolucao DATE NOT NULL,
    valor_diaria DECIMAL(10, 2) NOT NULL,
    valor_final DECIMAL(10, 2),
    FOREIGN KEY (cod_veiculo) REFERENCES Veiculo(cod_veiculo),
    FOREIGN KEY (cod_cliente) REFERENCES Cliente(cod_cliente)
);

SHOW TABLES;

SELECT * FROM locadora;

INSERT INTO Locadora (nome, cnpj, endereco, ddd, telefone) 
VALUES ('Locadora Teste', '12345678901234', 'Endereço Exemplo', 11, '987654321');


UPDATE usuario SET nivel = 2 WHERE cod_usuario = 1;
