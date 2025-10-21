-- SQL completo com exemplo
CREATE DATABASE IF NOT EXISTS sistema_veiculos3 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sistema_veiculos3;

CREATE TABLE IF NOT EXISTS proprietario (
  id_prop INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  telefone VARCHAR(30),
  email VARCHAR(50),
  cpf VARCHAR(30),
  registro VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS veiculos (
  id_veic INT AUTO_INCREMENT PRIMARY KEY,
  placa VARCHAR(10) NOT NULL UNIQUE,
  modelo VARCHAR(50),
  cor VARCHAR(30),
  id_prop INT,
  FOREIGN KEY (id_prop) REFERENCES proprietario(id_prop) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL,
  senha VARCHAR(255) NOT NULL,
  nivel VARCHAR(20) DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- usuario exemplo (senha 123 em MD5 para compatibilidade com sistemas antigos)
INSERT INTO usuarios (usuario, senha, nivel) VALUES
('admin', '202cb962ac59075b964b07152d234b70', 'admin');

-- exemplo de proprietario  veiculo
INSERT INTO proprietario (nome, telefone, email, cpf, registro) VALUES
('Jean Coelho', '(11)99999-9999', 'jean@example.com', '000.000.000-00', 'RA1234');

INSERT INTO veiculos (placa, modelo, cor, id_prop) VALUES
('ABC1234', 'Onix', 'Prata', 1);
