<?php 
include_once('../../config.php'); // Certifique-se de que o arquivo de configuração está correto.

if (isset($_GET['id'])) { // Verifica se o ID foi passado via GET
    $cod_veiculo = mysqli_real_escape_string($conexao, $_GET['id']); // Escapa o valor para evitar injeção SQL

    $sql = "
    SELECT 
        Veiculo.nome AS veiculo_nome,
        Veiculo.placa,
        Veiculo.valor_diaria,
        Veiculo.ano_fabricacao,
        Veiculo.cor,
        Veiculo.modelo,
        Locadora.nome AS locadora_nome
    FROM Veiculo
    INNER JOIN Locadora ON Veiculo.cod_locadora = Locadora.cod_locadora
    WHERE Veiculo.cod_veiculo = '$cod_veiculo';
    ";

    $query = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($query) > 0) {
        $veiculoData = mysqli_fetch_assoc($query); // Obtém os dados do veículo como um array associativo
    } else {
        die("Veículo não encontrado.");
    }
} else {
    die("ID do veículo não fornecido.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizualizar de Veículo</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-veiculos.php" class="btn">Voltar</a>
    <div class="login-container">
        <h1><i class="bi bi-eye"></i>Visualizar Veículo</h1>
        <hr>
        <label for="">Nome do Veículo:</label>
        <p><?= htmlspecialchars($veiculoData['veiculo_nome']) ?></p>
        <hr>

        <label for="">Placa:</label>
        <p><?= htmlspecialchars($veiculoData['placa']) ?></p>
        <hr>

        <label for="">Valor da Diária:</label>
        <p>R$ <?= htmlspecialchars($veiculoData['valor_diaria']) ?></p>
        <hr>

        <label for="">Ano de Fabricação:</label>
        <p><?= htmlspecialchars($veiculoData['ano_fabricacao']) ?></p>
        <hr>

        <label for="">Cor:</label>
        <p><?= htmlspecialchars($veiculoData['cor']) ?></p>
        <hr>

        <label for="">Modelo:</label>
        <p><?= htmlspecialchars($veiculoData['modelo']) ?></p>
        <hr>

        <label for="">Locadora:</label>
        <p><?= htmlspecialchars($veiculoData['locadora_nome']) ?></p>
        <br>
    </div>
</body>

</html>