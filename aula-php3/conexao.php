<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbnome ="biblioteca";

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbnome");
    $pdo->exec("USE $dbnome");
   
    $sql="CREATE TABLE IF NOT EXISTS leitores (
        idleitor INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL UNIQUE,
        senha VARCHAR(64) NOT NULL 
    )";
    $pdo->exec($sql);
}
catch(PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>
