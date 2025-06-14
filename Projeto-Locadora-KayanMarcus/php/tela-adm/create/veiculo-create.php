<?php  

if (isset($_POST['submit'])) {
    include_once('../../config.php');

    // Pegando os valores do formulário
    $nome = $_POST['nome'];
    $placa = $_POST['placa'];
    $valor_diaria = $_POST['valor_diaria'];
    $ano_fabricacao = $_POST['ano_fabricacao'];
    $cor = $_POST['cor'];
    $modelo = $_POST['modelo'];
    $cod_locadora = $_POST['cod_locadora'];

    // Preparar e verificar o código da locadora
    $sqlCheckLocadora = "SELECT cod_locadora FROM Locadora WHERE cod_locadora = ?";
    $stmtCheck = mysqli_prepare($conexao, $sqlCheckLocadora);
    mysqli_stmt_bind_param($stmtCheck, "i", $cod_locadora);
    mysqli_stmt_execute($stmtCheck);
    $resultCheckLocadora = mysqli_stmt_get_result($stmtCheck);

    if (mysqli_num_rows($resultCheckLocadora) > 0) {
        // Locadora encontrada, inserir veículo
        $sqlVeiculo = "INSERT INTO veiculo (cod_locadora, nome, placa, valor_diaria, ano_fabricacao, cor, modelo) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmtVeiculo = mysqli_prepare($conexao, $sqlVeiculo);
        mysqli_stmt_bind_param($stmtVeiculo, "issdiss", $cod_locadora, $nome, $placa, $valor_diaria, $ano_fabricacao, $cor, $modelo);

        if (mysqli_stmt_execute($stmtVeiculo)) {
            // Redireciona para a tela de veículos com sucesso
            header('Location: ../tela-veiculos.php');
        } else {
            // Exibe erro ao inserir veículo
            $erro = "Erro ao inserir o veículo: " . mysqli_error($conexao);
        }
    } else {
        // Locadora não encontrada
        $erro = "Erro: O código da locadora selecionado não existe.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Cadastro de Novo Veículo</title>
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
        <form action="veiculo-create.php" method="POST">
            <h1><i class="bi bi-plus-square"></i> Cadastro de Veículo</h1>
            <hr>
            <!-- Exibe mensagem de erro, se houver -->
            <?php if (isset($erro)): ?>
            <div style="color: red; margin-bottom: 15px;"><?php echo $erro; ?></div>
            <?php endif; ?>

            <label for="nome">Nome do Veículo</label>
            <input type="text" name="nome" id="nome" placeholder="Nome do Veículo" required>
            <hr>

            <label for="placa">Placa</label>
            <input type="text" name="placa" id="placa" placeholder="Placa (ex: ABC-1234)" required>
            <hr>

            <label for="valor_diaria">Valor da Diária (R$)</label>
            <input type="number" step="0.01" name="valor_diaria" id="valor_diaria" placeholder="Valor da Diária"
                required>
            <hr>

            <label for="ano_fabricacao">Ano de Fabricação</label>
            <input type="number" name="ano_fabricacao" id="ano_fabricacao" placeholder="Ano de Fabricação" required>
            <hr>

            <label for="cor">Cor</label>
            <input type="text" name="cor" id="cor" placeholder="Cor do Veículo" required>
            <hr>

            <label for="modelo">Modelo</label>
            <input type="text" name="modelo" id="modelo" placeholder="Modelo do Veículo" required>
            <hr>

            <label for="cod_locadora">Código da Locadora</label>
            <input type="number" name="cod_locadora" id="cod_locadora" placeholder="Código da Locadora" required>
            <hr>

            <input type="submit" name="submit" id="submit">
        </form>
    </div>
</body>

</html>