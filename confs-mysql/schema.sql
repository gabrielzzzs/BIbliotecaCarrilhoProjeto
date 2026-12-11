-- Carrilho Biblioteca
-- Estrutura do banco de dados.

CREATE DATABASE IF NOT EXISTS loja_db
  CHARACTER SET utf8mb4;

USE loja_db;

CREATE TABLE IF NOT EXISTS Livro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    quantidade INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Emprestimo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    livro_id INT NOT NULL,
    nome_leitor VARCHAR(100) NOT NULL,
    data_emprestimo DATE NOT NULL,
    data_devolucao DATE NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'em andamento',
    FOREIGN KEY (livro_id) REFERENCES Livro(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
