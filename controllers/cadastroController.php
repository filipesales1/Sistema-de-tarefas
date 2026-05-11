<?php

require "../config/database.php";

$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$senha = trim($_POST['senha']);

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try{
    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam("nome", $nome);
    $stmt->bindParam("email", $email);
    $stmt->bindParam("senha", $senhaHash);

    $stmt->execute();

    header("location: ../pages/login.php");

    
} catch (PDOException $e){
    
    echo "Erro ao cadastrar usuário: " . $e->getMessage();
}



?>