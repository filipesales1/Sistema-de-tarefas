<?php 

session_start();

if(!isset($_SESSION['usuario_id'])) {
    header("location: login.php");
    exit;
}

include "../includes/header.php";

?>

<h2>Bem vindo, <?php echo $_SESSION['usuario_nome']; ?> !</h2>

<p>Voce esta logado no sistema. </p>

<a href="../controllers/logout.php">Sair</a>

<?php 

include "../includes/footer.php";

?>



