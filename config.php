<?php
$host = "localhost";
$dbName = "crudphp";
$username = "root";
$password = "dev15";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
    ]);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

//Após criar o Banco usando Sql no MYSQL WorkBench, usei o config.php para fazer a conexão com o mesmo e usando um try-catch para caso ocorra algum erro na hora da conexão