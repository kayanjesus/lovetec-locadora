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
    <title>Tela Inicial ADM</title>
    <link rel="stylesheet" href="../css/tela-de-adm.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>
    <div class="btn-voltar"><a href="tela-de-login.php">Sair</a></div>
    <nav>
        <ul id="menu-h">
            <li><a href="tela-adm/tela-clientes.php">Clientes <i class="bi bi-person-badge-fill"></i> </a></li>
            <li><a href="tela-adm/tela-locadora.php">Locadora <i class="bi bi-building-gear"></i></a></li>
            <li><a href="tela-adm/tela-veiculos.php">Veículos <i class="bi bi-car-front-fill"></i></a></li>
            <li><a href="tela-adm/tela-locacoes.php">Locações <i class="bi bi-calendar-check-fill"></i></a></li>
        </ul>
    </nav>

</body>

</html>