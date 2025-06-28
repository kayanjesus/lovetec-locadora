-- Banco de dados Projeto Locadora. ALunos: Kayan e Marcus. BD II e PW II Desenvolvimento de Sistemas Noite.

-- Criação do banco de dados da nossa locadora
CREATE DATABASE locadora;
USE locadora;

-- DROP DATABASE locadora;(caso queira apagar depois)

-- Tabela Locadora 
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

-- Por favor criar pelo menos 2 cadastros na tela de cadastro para poder acessar a tela de usuario onde o nivel = 1(por padrão)
-- , e criar um cadastro para acessar a tela de adm onde o nivel vai ser transformado em 2.

-- Transforma o usuario com codigo 1 em um adm do sistema, por meio do campo nivel(Usar apenas caso queira ver as telas de adm).
UPDATE usuario SET nivel = 2 WHERE cod_usuario = 1; 

-- Comando apenas caso queira checar os clientes cadastrados no sistema por aqui.
SELECT * FROM cliente;

-- Insere já um cadastro de uma locadora para fazer os inserts dos veiculos depois.
INSERT INTO Locadora (nome, cnpj, endereco, ddd, telefone) 
VALUES ('Locadora LOVETEC', '12345678901234', 'JD ANGELA', 11, '987654321');

-- Insere varios veiculos para abastecer bem o sistema. (São poucos mas podem ser inseridos mais por meio do adm)
INSERT INTO veiculo (cod_veiculo, cod_locadora, nome, placa, valor_diaria, ano_fabricacao, cor, modelo) 
VALUES 
(1, 2, 'Chevrolet Onix', 'ABC1234', 120.00, 2024, 'Branco', 'Onix Joy'),
(2, 2, 'Fiat Argo', 'DEF5678', 110.00, 2024, 'Branco', 'Argo Drive'),
(3, 2, 'Ford Ka', 'GHI9101', 105.00, 2024, 'Branco', 'Ka SE'),
(4, 2, 'Hyundai HB20', 'JKL1122', 130.00, 2024, 'Branco', 'HB20 Comfort Plus'),
(5, 2, 'Honda Fit', 'MNO3344', 140.00, 2024, 'Branco', 'Fit LX'),
(6, 2, 'Chevrolet Prisma', 'PQR5566', 125.00, 2024, 'Branco', 'Prisma Joy'),
(7, 2, 'Renault Kwid', 'STU7788', 95.00, 2024, 'Branco', 'Kwid Life'),
(8, 2, 'Volkswagen Gol', 'VWX9900', 100.00, 2024, 'Branco', 'Gol 1.0');