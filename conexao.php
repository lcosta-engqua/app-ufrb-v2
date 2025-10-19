<?php 
$host = 'localhost';
$db = 'appp';
$user = 'root';
$pass = '';
$charset ='utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(dsn:$dsn,username:$user,password:$pass,options:$options);
    #echo"conectado";
} catch (\PDOException $e){
    die("Erro na conexão: ". $e->getMessage());
}

?>