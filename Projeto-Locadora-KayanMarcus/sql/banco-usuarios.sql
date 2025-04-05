CREATE DATABASE formulario_marcus;

USE formulario_marcus;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY, -- Chave primária
    nome VARCHAR(100) NOT NULL,        -- Nome do usuário
    email VARCHAR(150) NOT NULL UNIQUE, -- Email único
    senha VARCHAR(255) NOT NULL,       -- Senha do usuário
    telefone VARCHAR(15),              -- Telefone principal
    cidade VARCHAR(100),               -- Cidade do usuário
    data_nascimento DATE               -- Data de nascimento
);
