<?php

session_start();
require "../config/database.php";

$email = trim($_POST['email']);
$senha = trim($_POST['senha']);

$sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(":email", $email);

$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    header("location: ../pages/dashboard.php");
    exit;

} else {
    echo "Email ou senha inválidos! ";
}


?>