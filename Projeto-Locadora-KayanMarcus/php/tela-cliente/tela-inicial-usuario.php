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
<!-- <!DOCTYPE html>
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

</html> -->

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalho Locadora Kayan e Marcus</title>
    <link rel="stylesheet" href="../../css/tela-usuario-cliente.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <a href="../tela-de-login.php"><i class="bi bi-box-arrow-left"></i> Sair</a>
    <nav>
        <ul id="menu-h">
            <li><a href="tela-inicial-usuario.php">Home <i class="bi bi-house-door-fill"></i> </a></li>
            <li><a href="sobre-cliente.php">Sobre <i class="bi bi-file-earmark-person"></i></a></li>
            <li><a href="links-cliente.php">Links <i class="bi bi-chat-left-heart-fill"></i></a></li>
            <li><a href="minhas-locacoes.php">Minhas Locações <i class="bi bi-calendar-check-fill"></i></a></li>
        </ul>
    </nav>

    <section id="hero">
        <div class="hero">
            <div class="overlay"></div>
            <div class="content">
                <?php
            echo "<br> <h1>Seja bem vindo <br><br> $logado a LOVETEC</h1> <br>";
            ?>
                <a href="tela-aluguel-veiculos.php" class="btn">Alugar</a>
            </div>
        </div>
    </section>



</body>

</html>
<?php ?>