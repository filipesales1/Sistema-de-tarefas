<?php 

    include "../includes/header.php";
    
?>

<h2>Login</h2>

<form action="../controllers/loginController.php" method="POST">
    <label>Email: </label><br>+
    <input type="email" name="email" required><br><br>

    <label>Senha</label><br>
    <input type="password" name="senha" required><br><br>

    <button type="submit">ENTRAR</button>
</form>

<?php 

    include "../includes/footer.php";

?>