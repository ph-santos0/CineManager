CREATE DATABASE IF NOT EXISTS cinema_db;
USE cinema_db;

DROP TABLE IF EXISTS filmes;
DROP TABLE IF EXISTS diretores;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password) VALUES ('admin', '1234');

CREATE TABLE diretores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    nacionalidade VARCHAR(50),
    nota INT DEFAULT 5
);

CREATE TABLE filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    ano INT NOT NULL,
    diretor_id INT,
    nota INT DEFAULT 5,
    FOREIGN KEY (diretor_id) REFERENCES diretores(id) ON DELETE SET NULL
);

INSERT INTO diretores (nome, nacionalidade, nota) VALUES 
('Christopher Nolan', 'Reino Unido', 5),
('Steven Spielberg', 'EUA', 4),
('Quentin Tarantino', 'EUA', 5);

INSERT INTO filmes (titulo, ano, diretor_id, nota) VALUES 
('Interestelar', 2014, 1, 5),
('A Origem', 2010, 1, 5),
('Tubarão', 1975, 2, 4),
('Pulp Fiction', 1994, 3, 5);