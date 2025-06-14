<?php
include_once('../../config.php');

// Verifica se o ID foi passado
if (!isset($_GET['id'])) {
    die('ID do veículo não informado.');
}

// Obtém os dados do veículo pelo ID
$id = $_GET['id'];
$sql = "SELECT * FROM veiculo WHERE cod_veiculo = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die('Veículo não encontrado.');
}

$veiculo = mysqli_fetch_assoc($result);

// Atualizar os dados no banco
if (isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $placa = $_POST['placa'];
    $valor_diaria = $_POST['valor_diaria'];
    $ano_fabricacao = $_POST['ano_fabricacao'];
    $cor = $_POST['cor'];
    $modelo = $_POST['modelo'];
    $cod_locadora = $_POST['cod_locadora'];

    $sqlUpdate = "UPDATE veiculo 
                  SET nome = ?, placa = ?, valor_diaria = ?, ano_fabricacao = ?, cor = ?, modelo = ?, cod_locadora = ? 
                  WHERE cod_veiculo = ?";
    $stmtUpdate = mysqli_prepare($conexao, $sqlUpdate);
    mysqli_stmt_bind_param($stmtUpdate, "ssdissii", $nome, $placa, $valor_diaria, $ano_fabricacao, $cor, $modelo, $cod_locadora, $id);

    if (mysqli_stmt_execute($stmtUpdate)) {
        header('Location: ../tela-veiculos.php');
    } else {
        $erro = "Erro ao atualizar o veículo: " . mysqli_error($conexao);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Veículo</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-veiculos.php" class="btn">Voltar</a>
    <div class="login-container">
        <form action="" method="POST">
            <h1><i class="bi bi-pencil-square"></i>Editar Veículo</h1>

            <?php if (isset($erro)): ?>
            <div style="color: red; margin-bottom: 15px;"><?php echo $erro; ?></div>
            <?php endif; ?>
            <hr>
            <label for="nome">Nome do Veículo</label>
            <input type="text" name="nome" id="nome" value="<?php echo $veiculo['nome']; ?>" required>
            <hr>

            <label for="placa">Placa</label>
            <input type="text" name="placa" id="placa" value="<?php echo $veiculo['placa']; ?>" required>
            <hr>

            <label for="valor_diaria">Valor da Diária (R$)</label>
            <input type="number" step="0.01" name="valor_diaria" id="valor_diaria"
                value="<?php echo $veiculo['valor_diaria']; ?>" required>
            <hr>

            <label for="ano_fabricacao">Ano de Fabricação</label>
            <input type="number" name="ano_fabricacao" id="ano_fabricacao"
                value="<?php echo $veiculo['ano_fabricacao']; ?>" required>
            <hr>

            <label for="cor">Cor</label>
            <input type="text" name="cor" id="cor" value="<?php echo $veiculo['cor']; ?>" required>
            <hr>

            <label for="modelo">Modelo</label>
            <input type="text" name="modelo" id="modelo" value="<?php echo $veiculo['modelo']; ?>" required>
            <hr>

            <label for="cod_locadora">Código da Locadora</label>
            <input type="number" name="cod_locadora" id="cod_locadora" value="<?php echo $veiculo['cod_locadora']; ?>"
                required>
            <br><br>

            <input type="submit" name="submit" id="submit">
        </form>
    </div>
</body>

</html>