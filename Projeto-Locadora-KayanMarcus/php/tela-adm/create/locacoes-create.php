<?php 
if (isset($_POST['submit'])) {
    include_once('../config.php');

    $cod_veiculo = $_POST['cod_veiculo'];
    $cod_cliente = $_POST['cod_cliente'];
    $data_locacao = $_POST['data_locacao'];
    $data_devolucao = $_POST['data_devolucao'];
    $valor_diaria = $_POST['valor_diaria'];
    $valor_final = $_POST['valor_final']; // Pode ser calculado ou inserido manualmente

    // Verificar se o cliente existe
    $sqlVerificaCliente = "SELECT * FROM cliente WHERE cod_cliente = '$cod_cliente'";
    $resultCliente = mysqli_query($conexao, $sqlVerificaCliente);

    if (mysqli_num_rows($resultCliente) > 0) {
        // Cliente existe, então insira na tabela locacao
        $sqlLocacao = "
            INSERT INTO locacao (cod_veiculo, cod_cliente, data_locacao, data_devolucao, valor_diaria, valor_final)
            VALUES ('$cod_veiculo', '$cod_cliente', '$data_locacao', '$data_devolucao', '$valor_diaria', '$valor_final')
        ";

        if (mysqli_query($conexao, $sqlLocacao)) {
            header('Location: ../tela-locacoes.php'); // Redireciona para a página de locações
        } else {
            die("Erro ao inserir na tabela Locacao: " . mysqli_error($conexao));
        }
    } else {
        // Cliente não existe, exibe um erro
        echo "Erro: O cliente com o código fornecido não existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Cadastro de Locação</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-locacoes.php" class="btn">Voltar</a>
    <div class="login-container">
        <form action="" method="POST">
            <!-- Ação vazia para enviar para o próprio arquivo -->
            <h1><i class="bi bi-plus-square"></i> Cadastro de Locação</h1>
            <hr>
            <label for="">Código do Veículo</label>
            <input type="number" name="cod_veiculo" id="cod_veiculo" placeholder="Código do Veículo" required>
            <hr>
            <label for="">Código do Cliente</label>
            <input type="number" name="cod_cliente" id="cod_cliente" placeholder="Código do Cliente" required>
            <hr>
            <label for="">Data da Locação</label>
            <input type="date" name="data_locacao" id="data_locacao" required>
            <hr>
            <label for="">Data de Devolução</label>
            <input type="date" name="data_devolucao" id="data_devolucao" required>
            <hr>
            <label for="">Valor da Diária</label>
            <input type="number" name="valor_diaria" id="valor_diaria" placeholder="Valor da Diária" required>
            <hr>
            <label for="">Valor Final</label>
            <input type="number" name="valor_final" id="valor_final" placeholder="Valor Final" required>
            <hr>
            <input type="submit" name="submit" id="submit">
            <br>
            <br>
        </form>
    </div>
</body>

</html>