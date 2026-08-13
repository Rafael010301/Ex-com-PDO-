<?php 
$host = "localhost";
$user = "root";
$pwd = "";
$db = "loja_virtual_bd";
try{
    $pdo = new PDO("mysql:host=$host",$user, $pwd);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db");
    $pdo->exec("USE $db");

    $sql = "CREATE TABLE IF NOT EXISTS clientes(
        id_cliente INT PRIMARY KEY  AUTO_INCREMENT,
        nome_cliente VARCHAR(30) NOT NULL UNIQUE,
        senha_cliente VARCHAR(255) NOT NULL,
        email_cliente VARCHAR(40)
    )";
    $pdo->exec($sql);
} catch (PDOException $e){
    die(" Erro na conexão com o banco de dados " . $e->getMessage());
};
?>