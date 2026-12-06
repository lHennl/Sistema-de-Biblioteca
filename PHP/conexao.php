<?php

// Tentei adaptar do código de conexão da professora

$host = "localhost";
$banco = "tooca";
$usuario = "root";
$senha = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Erro ao conectar com o banco de dados.");

}

?>
