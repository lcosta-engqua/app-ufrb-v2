<?php 
require "../conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $senha = $_POST["senha"];
    $email = $_POST["email"]; 

}


$sql = "SELECT * FROM voluntarios WHERE email = '$email' AND senha = '$senha'";
$stmt = $pdo->prepare(query: $sql);
$stmt->execute();
$row = $stmt->fetch();

if (!empty($row)){
    $status = true;
    $mensagem = "Bem-vindo!"."<br><br><br>";
} else {

    $sql = "SELECT * FROM pcd WHERE email = '$email' AND senha = '$senha'";
$stmt = $pdo->prepare(query: $sql);
$stmt->execute();
$row = $stmt->fetch();

if (!empty($row)){
    $status = true;
    $mensagem = "Bem-vindo!"."<br><br><br>";
} else
    $status = false;
    $mensagem = "Login falhou.";
}

    header("Location: ../front/home.php");

?>