<?php
$DB_HOST='localhost'; $DB_USER='root'; $DB_PASS=''; $DB_NAME='carros_db';
$conn = new mysqli($DB_HOST,$DB_USER,$DB_PASS);
if ($conn->connect_error) die("Conexão falhou: ".$conn->connect_error);
$conn->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($DB_NAME);
$conn->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL DEFAULT 'Administrador', email VARCHAR(120) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
$conn->query("CREATE TABLE IF NOT EXISTS automoveis (id INT AUTO_INCREMENT PRIMARY KEY, modelo VARCHAR(100) NOT NULL, ano INT NOT NULL, chassi VARCHAR(50) UNIQUE NOT NULL, batido VARCHAR(255), aro VARCHAR(20), cor VARCHAR(50), modificacao TEXT, proprietario VARCHAR(100), legal ENUM('Sim','Não') DEFAULT 'Sim', multa ENUM('Sim','Não') DEFAULT 'Não', fotos TEXT NULL, leiloado ENUM('Sim','Não') DEFAULT 'Não', ano_leilao INT NULL, valor_leilao DECIMAL(12,2) NULL, fotos_leilao TEXT NULL, criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
$adminEmail='admin@local.test'; $adminPass='admin123'; $hash = password_hash($adminPass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?"); $stmt->bind_param('s',$adminEmail); $stmt->execute(); $res = $stmt->get_result();
if ($res->num_rows===0) { $stmt = $conn->prepare("INSERT INTO users (name,email,password_hash) VALUES ('Administrador',?,?)"); $stmt->bind_param('ss',$adminEmail,$hash); $stmt->execute(); echo "Admin criado: admin@local.test / admin123<br>"; } else echo "Admin já existe.<br>";
echo "Setup concluído. Remova setup.php após uso.<br><a href='login.php'>Ir para Login</a>";
?>
