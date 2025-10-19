<?php
require "../conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST["name"];
    $senha = $_POST["senha"];
    $email = $_POST["email"]; 
    $idade = $_POST["dtNastcimento"]; 
    $pcd = $_POST["tipoDeficiencia"];     

}


$sql = "SELECT * FROM voluntarios WHERE email = '$email' ";
$stmt = $pdo->prepare(query: $sql);
$stmt->execute();
$row = $stmt->fetch();
    
if(empty($row)){
    $sql = "INSERT INTO pcd (nome,idade,email,senha,pcd) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare(query: $sql);
    $stmt->execute(params: [$nome,$idade,$email,$senha,$pcd]);

    header("Location: ../front/home.php");
}else{
    echo"Usuario já existe.";
}