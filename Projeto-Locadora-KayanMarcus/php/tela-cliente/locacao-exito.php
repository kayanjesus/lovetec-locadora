<?php
include_once('../config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cod_cliente'], $_POST['cod_veiculo'], $_POST['data_locacao'], $_POST['data_devolucao'], $_POST['valor_diaria'])) {
    // Sanitizar e validar os dados recebidos
    $cod_cliente = (int)$_POST['cod_cliente'];
    $cod_veiculo = (int)$_POST['cod_veiculo'];
    $data_locacao = mysqli_real_escape_string($conexao, $_POST['data_locacao']);
    $data_devolucao = mysqli_real_escape_string($conexao, $_POST['data_devolucao']);
    $valor_diaria = (float)$_POST['valor_diaria'];

    // Validações adicionais
    if (!$cod_cliente || !$cod_veiculo || !$data_locacao || !$data_devolucao || !$valor_diaria) {
        die('Erro: Dados inválidos fornecidos.');
    }

    // Calcular o valor final com base nas datas e no valor da diária
    $date1 = new DateTime($data_locacao);
    $date2 = new DateTime($data_devolucao);
    $diff = $date1->diff($date2);
    $dias = $diff->days;

    // Se a data de devolução for antes da data de locação
    if ($dias <= 0) {
        die('Erro: A data de devolução deve ser posterior à data de locação.');
    }

    $valor_final = $dias * $valor_diaria;

    // Verificar se o cliente existe
    $sqlVerificaCliente = "SELECT * FROM cliente WHERE cod_cliente = $cod_cliente";
    $resultCliente = mysqli_query($conexao, $sqlVerificaCliente);

    if (mysqli_num_rows($resultCliente) > 0) {
        // Inserir os dados na tabela locacao
        $sqlLocacao = "
            INSERT INTO locacao (cod_veiculo, cod_cliente, data_locacao, data_devolucao, valor_diaria, valor_final)
            VALUES ($cod_veiculo, $cod_cliente, '$data_locacao', '$data_devolucao', $valor_diaria, $valor_final)
        ";

        if (mysqli_query($conexao, $sqlLocacao)) {
            header('Location: tela-aluguel-veiculos.php');
            exit; // Encerra o script após o redirecionamento
        } else {
            die("Erro ao registrar a locação: " . mysqli_error($conexao));
        }
    } else {
        die('Erro: Cliente não encontrado.');
    }
} elseif (isset($_GET['cod_cliente'], $_GET['cod_veiculo'])) {
    // Recuperar os parâmetros enviados via GET
    $cod_cliente = (int)$_GET['cod_cliente'];
    $cod_veiculo = (int)$_GET['cod_veiculo'];

    // Obter informações do veículo
    $sqlVeiculo = "SELECT * FROM veiculo WHERE cod_veiculo = $cod_veiculo";
    $resultVeiculo = mysqli_query($conexao, $sqlVeiculo);

    if ($resultVeiculo && mysqli_num_rows($resultVeiculo) > 0) {
        $veiculoData = mysqli_fetch_assoc($resultVeiculo);
    } else {
        die('Erro: Veículo não encontrado.');
    }
} else {
    die('Erro: Parâmetros ausentes.');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processar Locação</title>
    <link rel="stylesheet" href="../../css/create-css/cliente-create.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="tela-aluguel-veiculos.php" class="btn">Voltar</a>
    <div class="login-container">
        <h1><i class="bi bi-eye"></i>Processar Locação</h1>
        <form action="locacao-exito.php" method="POST">
            <input type="hidden" name="cod_cliente" value="<?= htmlspecialchars($cod_cliente) ?>">
            <input type="hidden" name="cod_veiculo" value="<?= htmlspecialchars($cod_veiculo) ?>">
            <input type="hidden" name="valor_diaria" value="<?= htmlspecialchars($veiculoData['valor_diaria']) ?>">

            <label for="veiculo_nome">Veículo:</label>
            <p><?= htmlspecialchars($veiculoData['nome']) ?></p>
            <hr>

            <label for="valor_diaria">Valor da Diária:</label>
            <p>R$ <?= htmlspecialchars($veiculoData['valor_diaria']) ?></p>
            <hr>

            <label for="data_locacao">Data de Locação:</label>
            <input type="date" name="data_locacao" required>
            <hr>

            <label for="data_devolucao">Data de Devolução:</label>
            <input type="date" name="data_devolucao" required>
            <hr>

            <button type="submit" name="submit" class="btn">Confirmar Locação</button>
        </form>
    </div>
</body>

</html>