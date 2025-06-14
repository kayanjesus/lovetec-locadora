<?php
include_once('../../config.php'); // Certifique-se de que o arquivo de configuração está correto.

if (isset($_GET['id'])) { // Verifica se o ID foi passado via GET
    $cod_locacao = mysqli_real_escape_string($conexao, $_GET['id']); // Escapa o valor para evitar injeção SQL
    $sql = "
    SELECT 
        locacao.cod_veiculo,
        locacao.cod_cliente,
        locacao.data_locacao,
        locacao.data_devolucao,
        locacao.valor_diaria,
        locacao.valor_final,
        veiculo.modelo AS veiculo_modelo,
        cliente.nome AS cliente_nome,
        usuario.email AS usuario_email
    FROM locacao
    INNER JOIN veiculo ON locacao.cod_veiculo = veiculo.cod_veiculo
    INNER JOIN cliente ON locacao.cod_cliente = cliente.cod_cliente
    INNER JOIN usuario ON cliente.cod_cliente = usuario.cod_usuario
    WHERE locacao.cod_locacao = '$cod_locacao';
    ";

    $query = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($query) > 0) {
        $locacaoData = mysqli_fetch_assoc($query); // Obtém os dados da locação como um array associativo
    } else {
        die("Locação não encontrada.");
    }
} else {
    die("ID da locação não fornecido.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Visualização de Locação</title>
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
        <h1><i class="bi bi-eye"></i>Visualizar Locação</h1>
        <hr>
        <label for="">Código do Veículo</label>
        <p><?= htmlspecialchars($locacaoData['cod_veiculo']) ?></p>
        <hr>

        <label for="">Modelo do Veículo</label>
        <p><?= htmlspecialchars($locacaoData['veiculo_modelo']) ?></p>
        <br>

        <label for="">Código do Cliente</label>
        <p><?= htmlspecialchars($locacaoData['cod_cliente']) ?></p>
        <hr>

        <label for="">Nome do Cliente</label>
        <p><?= htmlspecialchars($locacaoData['cliente_nome']) ?></p>
        <hr>

        <label for="">Email do Cliente</label>
        <p><?= htmlspecialchars($locacaoData['usuario_email']) ?></p>
        <hr>

        <label for="">Data da Locação</label>
        <p><?= htmlspecialchars($locacaoData['data_locacao']) ?></p>
        <hr>

        <label for="">Data de Devolução</label>
        <p><?= htmlspecialchars($locacaoData['data_devolucao']) ?></p>
        <hr>

        <label for="">Valor da Diária</label>
        <p><?= htmlspecialchars($locacaoData['valor_diaria']) ?></p>
        <hr>

        <label for="">Valor Final</label>
        <p><?= htmlspecialchars($locacaoData['valor_final']) ?></p>
        <br>
    </div>
</body>

</html>