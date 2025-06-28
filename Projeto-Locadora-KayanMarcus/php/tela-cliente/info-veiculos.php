<?php
include_once('../config.php');
session_start(); // Garante que a sessão está iniciada

$veiculoData = null;


if (isset($_GET['cod_veiculo'])) {
    $cod_veiculo = mysqli_real_escape_string($conexao, $_GET['cod_veiculo']);
    
    // Consulta SQL para buscar as informações do veículo
    $sql_veiculo = "
        SELECT 
            Veiculo.nome AS veiculo_nome,
            Veiculo.valor_diaria
        FROM Veiculo
        WHERE Veiculo.cod_veiculo = '$cod_veiculo';
    ";

    $result_veiculo = mysqli_query($conexao, $sql_veiculo);

    if ($result_veiculo && mysqli_num_rows($result_veiculo) > 0) {
        $veiculoData = mysqli_fetch_assoc($result_veiculo);
    } else {
        echo "<p>Veículo não encontrado.</p>";
    }
} else {
    echo "<p>Nenhum código de veículo fornecido.</p>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações do Veículo</title>
    <link rel="stylesheet" href="../../css/create-css/cliente-create.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <div class="login-container">
        <h1>Informações do Veículo <i class="bi bi-car-front-fill"></i></h1>
        <?php if ($veiculoData): ?>
        <p><strong>Nome:</strong> <?= htmlspecialchars($veiculoData['veiculo_nome'] ?? 'N/A') ?></p>
        <p><strong>Valor da Diária:</strong> R$ <?= htmlspecialchars($veiculoData['valor_diaria'] ?? 'N/A') ?></p>


        <form action="locacao-exito.php" method="GET">
            <input type="hidden" name="cod_veiculo" value="<?= htmlspecialchars($cod_veiculo) ?>">


            <input type="hidden" id="cod_cliente" name="cod_cliente"
                value="<?= htmlspecialchars($_SESSION['cod_cliente'] ?? '') ?>" readonly>

            <button type="submit">Alugar Veículo</button>
        </form>
        <?php else: ?>
        <p>Não foi possível carregar as informações do veículo.</p>
        <?php endif; ?>
    </div>
</body>

</html>