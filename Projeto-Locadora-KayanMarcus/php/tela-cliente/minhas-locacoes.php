<?php
include_once('../config.php');
session_start();

// Verificar se o cliente está logado e possui um código
if (isset($_SESSION['cod_cliente'])) {
    $cod_cliente = (int)$_SESSION['cod_cliente']; // Pega o código do cliente da sessão

    // Consultar as locações do cliente no banco de dados
    $sql = "
        SELECT locacao.cod_locacao, locacao.cod_veiculo, locacao.data_locacao, locacao.data_devolucao, 
               locacao.valor_final, veiculo.nome AS nome_veiculo 
        FROM locacao
        INNER JOIN veiculo ON locacao.cod_veiculo = veiculo.cod_veiculo
        WHERE locacao.cod_cliente = $cod_cliente
        ORDER BY locacao.data_locacao DESC
    ";

    $result = mysqli_query($conexao, $sql);

    if (!$result) {
        die('Erro ao buscar as locações: ' . mysqli_error($conexao));
    }
} else {
    // Redirecionar para a página de login se o cliente não estiver logado
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Locações</title>
    <link rel="stylesheet" href="../../css/tela-adm-css/tela-clientes.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
    <br>
    <br>
    <div class="tabela-crud">
        <h1>Minhas Locações <i class="bi bi-calendar-check-fill"></i></h1>
        <p>Acompanhe suas locações aqui!</p>
        <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Veículo</th>
                    <th>Data Locação</th>
                    <th>Data Devolução</th>
                    <th>Valor Final</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['cod_locacao']) ?></td>
                    <td><?= htmlspecialchars($row['nome_veiculo']) ?></td>
                    <td><?= htmlspecialchars($row['data_locacao']) ?></td>
                    <td><?= htmlspecialchars($row['data_devolucao']) ?></td>
                    <td>R$ <?= number_format($row['valor_final'], 2, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>Nenhuma locação encontrada para este cliente.</p>
        <?php endif; ?>
    </div>
</body>

</html>