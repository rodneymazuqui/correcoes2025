CREATE DATABASE IF NOT EXISTS atividade;
USE atividade;

CREATE TABLE vendedor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    salario DECIMAL(10,2) NOT NULL
);

INSERT INTO vendedor (nome, salario) VALUES
('João Silva', 2500.00),
('Maria Souza', 3200.50),
('Carlos Oliveira', 2800.75),
('Ana Lima', 3500.00);

DELIMITER $$

CREATE PROCEDURE listar_vendedores()
BEGIN
    SELECT nome, salario FROM vendedor;
END $$

DELIMITER ;
