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
    <br>
    <br>

    <section id="cards">
        <div class="card-container">

            <div class="card">
                <img src="../../img/carros/chevrolet-onix.png" alt="">
                <div class="card-content">
                    <h3>Chevrolet Onix</h3>
                    <label for="">Diaria: R$ 120,00</label>
                    <hr>
                    <label for="">Modelo: Onix Joy</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=1 cod_usuario=1" class="btn">Alugar</a>

                </div>
            </div>

            <div class="card">
                <img src="../../img/carros/Fiat Argo.png" alt="">
                <div class="card-content">
                    <h3>Fiat Argo</h3>
                    <label for="">Diaria: R$ 110,00</label>
                    <hr>
                    <label for="">Modelo: Argo Drive</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=2" class="btn">Alugar</a>
                </div>
            </div>

            <div class="card">
                <img src="../../img/carros/Ford Ka.png" alt="">
                <div class="card-content">
                    <h3>Ford Ka</h3>
                    <label for="">Diaria: R$ 105,00</label>
                    <hr>
                    <label for="">Modelo: Ka SE</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=3" class="btn">Alugar</a>
                </div>
            </div>

            <div class="card">
                <img src="../../img/carros/hiunday-hb20.png" alt="">
                <div class="card-content">
                    <h3>Hyundai HB20</h3>
                    <label for="">Diaria: R$ 130,00</label>
                    <hr>
                    <label for="">Modelo: HB20 Comfort Plus</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=4" class="btn">Alugar</a>
                </div>
            </div>

            <div class="card">
                <img src="../../img/carros/Honda Fit.png" alt="">
                <div class="card-content">
                    <h3>Honda Fit</h3>
                    <label for="">Diaria: R$ 140,00</label>
                    <hr>
                    <label for="">Modelo: Fit LX</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=5" class="btn">Alugar</a>
                </div>
            </div>

            <div class="card">
                <img src="../../img/carros/Prisma.png" alt="">
                <div class="card-content">
                    <h3>Chevrolet Prisma</h3>
                    <label for="">Diaria: R$ 125,00</label>
                    <hr>
                    <label for="">Modelo: Prisma Joy</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=6" class="btn">Alugar</a>
                </div>
            </div>

            <div class="card">
                <img src="../../img/carros/Renault Kwid.png" alt="">
                <div class="card-content">
                    <h3>Renault Kwid</h3>
                    <label for="">Diaria: R$ 95,00</label>
                    <hr>
                    <label for="">Modelo: Kwid Life</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=7" class="btn">Alugar</a>
                </div>
            </div>

            <div class="card">
                <img src="../../img/carros/volkswagen-gol.png" alt="">
                <div class="card-content">
                    <h3>Volkswagen Gol</h3>
                    <label for="">Diaria: R$ 100,00</label>
                    <hr>
                    <label for="">Modelo: Gol 1.0</label>
                    <hr>
                    <label for="">Ano fabricação: 2024</label>
                    <hr>
                    <a href="info-veiculos.php?cod_veiculo=8" class="btn">Alugar</a>
                </div>
            </div>


        </div>
    </section>
</body>

</html>