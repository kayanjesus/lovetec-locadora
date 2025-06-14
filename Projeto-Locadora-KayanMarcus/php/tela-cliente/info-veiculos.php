<?php
include_once('../config.php');
session_start(); // Garante que a sessão está iniciada

$veiculoData = null;

// Verifica se o parâmetro cod_veiculo foi enviado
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
</head>

<body>
    <h1>Informações do Veículo</h1>

    <?php if ($veiculoData): ?>
    <p><strong>Nome:</strong> <?= htmlspecialchars($veiculoData['veiculo_nome'] ?? 'N/A') ?></p>
    <p><strong>Valor da Diária:</strong> R$ <?= htmlspecialchars($veiculoData['valor_diaria'] ?? 'N/A') ?></p>

    <!-- Botão para redirecionar à página de locação -->
    <form action="locacao-exito.php" method="GET">
        <input type="hidden" name="cod_veiculo" value="<?= htmlspecialchars($cod_veiculo) ?>">

        <!-- Campo para o código do cliente preenchido automaticamente -->
        <input type="hidden" id="cod_cliente" name="cod_cliente"
            value="<?= htmlspecialchars($_SESSION['cod_cliente'] ?? '') ?>" readonly>

        <button type="submit">Alugar Veículo</button>
    </form>
    <?php else: ?>
    <p>Não foi possível carregar as informações do veículo.</p>
    <?php endif; ?>
</body>

</html>