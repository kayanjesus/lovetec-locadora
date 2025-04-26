<?php 
    session_start();
    // print_r($_SESSION);
    
    if((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true))
    {
        unset($_SESSION['email']);
        unset($_SESSION['senha']);
        header('Location: tela-de-login.php');
    }
    $logado = $_SESSION['email'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela Inicial Usuário</title>
    <link rel="stylesheet" href="../css/tela-inicial-usuario.css">
</head>

<body>
    <a href="tela-de-login.php">Sair</a>
    <nav>
        <div class="menu-h">
            <?php
            
            echo "<br> <h1>Seja bem vindo usuario ao sistema</h1>
            <h5>$logado</h5>";
            ?>
        </div>
    </nav>

</body>

</html>