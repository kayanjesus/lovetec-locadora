<?php 
include_once('../../config.php'); // Certifique-se de que o arquivo de configuração está correto.

if(isset($_GET['id'])) { // Verifica se o ID da locação foi passado via GET
    $cod_locacao = mysqli_real_escape_string($conexao, $_GET['id']); // Escapa o valor para evitar injeção SQL
    $sql = "
    SELECT 
        Locacao.cod_locacao,
        Locacao.data_locacao,
        Locacao.data_devolucao,
        Locacao.valor_diaria,
        Locacao.valor_final,
        Cliente.nome AS cliente_nome,
        Veiculo.modelo AS veiculo_modelo,
        Locacao.cod_cliente,
        Locacao.cod_veiculo
    FROM Locacao
    INNER JOIN Cliente ON Locacao.cod_cliente = Cliente.cod_cliente
    INNER JOIN Veiculo ON Locacao.cod_veiculo = Veiculo.cod_veiculo
    WHERE Locacao.cod_locacao = '$cod_locacao';
    ";

    $query = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($query) > 0) {
        $locacaoData = mysqli_fetch_assoc($query); // Obtém os dados da locação como um array associativo
    } else {
        die("Locação não encontrada.");
    }
} else {
    die("ID de locação não fornecido.");
}

// Verifica se o formulário foi submetido via POST
if(isset($_POST['submit'])) {
    // Coleta os dados enviados pelo formulário
    $data_locacao = mysqli_real_escape_string($conexao, $_POST['data_locacao']);
    $data_devolucao = mysqli_real_escape_string($conexao, $_POST['data_devolucao']);
    $valor_diaria = mysqli_real_escape_string($conexao, $_POST['valor_diaria']);
    $valor_final = mysqli_real_escape_string($conexao, $_POST['valor_final']);
    $cod_cliente = mysqli_real_escape_string($conexao, $_POST['cod_cliente']);
    $cod_veiculo = mysqli_real_escape_string($conexao, $_POST['cod_veiculo']);

    // Calcula o valor final (se não for enviado, pode ser calculado a partir da diferença entre as datas)
    if (empty($valor_final)) {
        $valor_final = calcularValorFinal($data_locacao, $data_devolucao, $valor_diaria);
    }

    // Atualiza os dados no banco
    $sql_update = "
    UPDATE Locacao
    SET 
        Locacao.data_locacao = '$data_locacao',
        Locacao.data_devolucao = '$data_devolucao',
        Locacao.valor_diaria = '$valor_diaria',
        Locacao.valor_final = '$valor_final',
        Locacao.cod_cliente = '$cod_cliente',
        Locacao.cod_veiculo = '$cod_veiculo'
    WHERE Locacao.cod_locacao = '$cod_locacao';
    ";

    if(mysqli_query($conexao, $sql_update)) {
        header('Location: ../tela-locacoes.php');
    } else {
        echo "Erro ao atualizar locação: " . mysqli_error($conexao);
    }
}

// Função para calcular o valor final
function calcularValorFinal($data_locacao, $data_devolucao, $valor_diaria) {
    $data_inicio = new DateTime($data_locacao);
    $data_fim = new DateTime($data_devolucao);
    $diferenca = $data_inicio->diff($data_fim);
    $dias = $diferenca->days;

    return $dias * $valor_diaria;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Locação</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900;1,100;1,200&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-locacoes.php" class="btn">Voltar</a>
    <div class="login-container">
        <form action="" method="POST">
            <h1><i class="bi bi-pencil-square"></i>Editar Locação</h1>
            <hr>
            <input type="hidden" name="id" value="<?= htmlspecialchars($locacaoData['cod_locacao']) ?>">

            <label for="">Data da Locação</label>
            <input type="date" name="data_locacao" value="<?= htmlspecialchars($locacaoData['data_locacao']) ?>"
                id="data_locacao" required>

            <hr>
            <label for="">Data de Devolução</label>
            <input type="date" name="data_devolucao" value="<?= htmlspecialchars($locacaoData['data_devolucao']) ?>"
                id="data_devolucao" required>
            <hr>
            <label for="">Valor Diária</label>
            <input type="number" name="valor_diaria" value="<?= htmlspecialchars($locacaoData['valor_diaria']) ?>"
                id="valor_diaria" placeholder="Valor Diária" required>
            <hr>>
            <label for="">Valor Final</label>
            <input type="number" name="valor_final" value="<?= htmlspecialchars($locacaoData['valor_final']) ?>"
                id="valor_final" placeholder="Valor Final" readonly>
            <hr>
            <label for="">Cliente</label>
            <select name="cod_cliente" id="cod_cliente" required>

                <!-- Aqui você pode preencher com os dados dos clientes -->
                <?php
                $clientes_sql = "SELECT cod_cliente, nome FROM Cliente";
                $clientes_result = mysqli_query($conexao, $clientes_sql);
                while ($cliente = mysqli_fetch_assoc($clientes_result)) {
                    $selected = ($cliente['cod_cliente'] == $locacaoData['cod_cliente']) ? 'selected' : '';
                    echo "<option value='{$cliente['cod_cliente']}' $selected>{$cliente['nome']}</option>";
                }
                ?>
            </select>
            <hr>
            <label for="">Veículo</label>
            <select name="cod_veiculo" id="cod_veiculo" required>
                <!-- Aqui você pode preencher com os dados dos veículos -->
                <?php
                $veiculos_sql = "SELECT cod_veiculo, nome FROM Veiculo";
                $veiculos_result = mysqli_query($conexao, $veiculos_sql);
                while ($veiculo = mysqli_fetch_assoc($veiculos_result)) {
                    $selected = ($veiculo['cod_veiculo'] == $locacaoData['cod_veiculo']) ? 'selected' : '';
                    echo "<option value='{$veiculo['cod_veiculo']}' $selected>{$veiculo['nome']}</option>";
                }
                ?>
            </select>
            <br>
            <br>

            <input type="submit" name="submit" id="submit" value="Atualizar">
        </form>
    </div>
</body>

</html>