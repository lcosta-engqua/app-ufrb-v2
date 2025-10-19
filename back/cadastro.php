<?php
require "../conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST["name"];
    $senha = $_POST["senha"];
    $email = $_POST["email"]; 
    $idade = $_POST["dtNastcimento"]; 
    $carro = $_POST["tipoCarro"];     

}


$sql = "SELECT * FROM voluntarios WHERE email = '$email' ";
$stmt = $pdo->prepare(query: $sql);
$stmt->execute();
$row = $stmt->fetch();
    
if(empty($row)){
    $sql = "INSERT INTO voluntarios (nome,idade,email,senha,tipo_de_carro) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare(query: $sql);
    $stmt->execute(params: [$nome,$idade,$email,$senha,$carro]);

    header("Location: ../front/home.php");
}else{
    echo"Usuario já existe.";
}


?>