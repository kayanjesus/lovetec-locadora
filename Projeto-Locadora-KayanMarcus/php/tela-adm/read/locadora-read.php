<?php
include_once('../../config.php'); // Certifique-se de que o arquivo de configuração está correto.

if(isset($_GET['id'])) { // Verifica se o ID foi passado via GET
    $cod_locadora = mysqli_real_escape_string($conexao, $_GET['id']); // Escapa o valor para evitar injeção SQL
    $sql = "
    SELECT 
        cod_locadora,
        nome,
        cnpj,
        endereco,
        ddd,
        telefone
    FROM Locadora
    WHERE cod_locadora = '$cod_locadora';
    ";

    $query = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($query) > 0) {
        $locadoraData = mysqli_fetch_assoc($query); // Obtém os dados da locadora como um array associativo
    } else {
        die("Locadora não encontrada.");
    }
} else {
    die("ID da locadora não fornecido.");
}

// Verifica se o formulário foi submetido via POST
if(isset($_POST['submit'])) {
    // Coleta os dados enviados pelo formulário
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $cnpj = mysqli_real_escape_string($conexao, $_POST['cnpj']);
    $endereco = mysqli_real_escape_string($conexao, $_POST['endereco']);
    $ddd = mysqli_real_escape_string($conexao, $_POST['ddd']);
    $telefone = mysqli_real_escape_string($conexao, $_POST['telefone']);

    // Atualiza os dados no banco
    $sql_update = "
    UPDATE Locadora
    SET 
        nome = '$nome',
        cnpj = '$cnpj',
        endereco = '$endereco',
        ddd = '$ddd',
        telefone = '$telefone'
    WHERE cod_locadora = '$cod_locadora';
    ";

    if(mysqli_query($conexao, $sql_update)) {
        
    } else {
        echo "Erro ao atualizar locadora: " . mysqli_error($conexao);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Locadora</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-locadora.php" class="btn">Voltar</a>
    <div class="login-container">
        <form action="" method="POST">
            <h1><i class="bi bi-eye"></i>Vizualizar Locadora</h1>
            <input type="hidden" name="id" value="<?= htmlspecialchars($locadoraData['cod_locadora']) ?>">
            <hr>
            <label for="">Nome da Locadora:</label>
            <p><?= htmlspecialchars($locadoraData['nome']) ?></p>
            <hr>
            <label for="">CNPJ:</label>
            <p><?= htmlspecialchars($locadoraData['cnpj']) ?></p>
            <hr>
            <label for="">Endereço:</label>
            <p><?= htmlspecialchars($locadoraData['endereco']) ?></p>
            <hr>
            <label for="">DDD:</label>
            <p><?= htmlspecialchars($locadoraData['ddd']) ?></p>
            <hr>
            <label for="">Telefone:</label>
            <p><?= htmlspecialchars($locadoraData['telefone']) ?></p>

            <br>
            <br>
        </form>
    </div>
</body>

</html>