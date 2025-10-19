CREATE DATABASE IF NOT  EXISTS appp;
USE appp;

CREATE TABLE voluntarios (
    id_voluntarios INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    idade VARCHAR (10) NOT NULL,
    email VARCHAR(100) NOT NULL ,
    senha VARCHAR(255) NOT NULL,
    tipo_de_carro VARCHAR(255) NOT NULL
);

CREATE TABLE pcd(
id_auxiliados INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100) NOT NULL,
idade VARCHAR (10) NOT NULL,
email VARCHAR(100) NOT NULL ,
senha VARCHAR(255) NOT NULL,
pcd VARCHAR (255) NOT NULL,
tipo_de_pcd VARCHAR(255)
);

CREATE TABLE pedidos(
id_pedidos INT AUTO_INCREMENT PRIMARY KEY,
id_auxiliados INT,
FOREIGN KEY (id_auxiliados) references auxiliados(id_auxiliados),
solicitacao VARCHAR(255) NOT NULL,
preco DECIMAL NOT NULL 
);

SELECT * FROM voluntarios;
SELECT * FROM pcd;