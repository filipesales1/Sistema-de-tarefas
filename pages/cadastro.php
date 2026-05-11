<?php

include "../includes/header.php";

?>

<h2> Cadatro de Usuário </h2>

<form action="../controllers/cadastroController.php" method="POST">
    <labe>Nome</label>
    <input type="text" name="nome" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Senha</label><br>
    <input type="password" name="senha" required><br><br>

    <button type="submit">Cadastrar</button>


    
</form>

