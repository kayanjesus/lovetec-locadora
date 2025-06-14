<?php 
include_once('../../config.php'); // Certifique-se de que o arquivo de configuração está correto.

if(isset($_GET['id'])) { // Verifica se o ID foi passado via GET
    $cod_usuario = mysqli_real_escape_string($conexao, $_GET['id']); // Escapa o valor para evitar injeção SQL
    $sql = "
    SELECT 
        Usuario.cod_usuario,
        Usuario.nome,
        Usuario.email,
        Usuario.senha,
        Cliente.data_nascimento,
        Cliente.cnh,
        Endereco_cliente.endereco,
        Tel_cliente.ddd,
        Tel_cliente.telefone
    FROM Usuario
    INNER JOIN Cliente ON Usuario.cod_usuario = Cliente.cod_usuario
    INNER JOIN Endereco_cliente ON Cliente.cod_endereco = Endereco_cliente.cod_endereco
    INNER JOIN Tel_cliente ON Cliente.cod_telcliente = Tel_cliente.cod_telcliente
    WHERE Usuario.cod_usuario = '$cod_usuario';
    ";

    $query = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($query) > 0) {
        $userData = mysqli_fetch_assoc($query); // Obtém os dados do usuário como um array associativo
    } else {
        die("Usuário não encontrado.");
    }
} else {
    die("ID de usuário não fornecido.");
}

// Verifica se o formulário foi submetido via POST
if(isset($_POST['submit'])) {
    // Coleta os dados enviados pelo formulário
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = mysqli_real_escape_string($conexao, $_POST['senha']);
    $telefone = mysqli_real_escape_string($conexao, $_POST['telefone']);
    $ddd = mysqli_real_escape_string($conexao, $_POST['ddd']);
    $endereco = mysqli_real_escape_string($conexao, $_POST['endereco']);
    $data_nascimento = mysqli_real_escape_string($conexao, $_POST['data_nascimento']);
    $cnh = mysqli_real_escape_string($conexao, $_POST['cnh']);

    // Atualiza os dados no banco
    $sql_update = "
    UPDATE Usuario
    INNER JOIN Cliente ON Usuario.cod_usuario = Cliente.cod_usuario
    INNER JOIN Endereco_cliente ON Cliente.cod_endereco = Endereco_cliente.cod_endereco
    INNER JOIN Tel_cliente ON Cliente.cod_telcliente = Tel_cliente.cod_telcliente
    SET 
        Usuario.nome = '$nome',
        Usuario.email = '$email',
        Usuario.senha = '$senha',
        Cliente.data_nascimento = '$data_nascimento',
        Cliente.cnh = '$cnh',
        Endereco_cliente.endereco = '$endereco',
        Tel_cliente.ddd = '$ddd',
        Tel_cliente.telefone = '$telefone'
    WHERE Usuario.cod_usuario = '$cod_usuario';
    ";

    if(mysqli_query($conexao, $sql_update)) {
        header('Location: ../tela-clientes.php');
    } else {
        echo "Erro ao atualizar usuário: " . mysqli_error($conexao);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-clientes.php" class="btn">Voltar</a>
    <div class="login-container">
        <form action="" method="POST">
            <h1><i class="bi bi-pencil-square"></i>Editar Usuário</h1>
            <input type="hidden" name="id" value="<?= htmlspecialchars($userData['cod_usuario']) ?>">
            <hr>
            <label for="">Nome completo</label>
            <input type="text" value="<?= htmlspecialchars($userData['nome']) ?>" name="nome" id="nome"
                placeholder="Nome Completo" required>
            <hr>
            <label for="">Email</label>
            <input type="email" value="<?= htmlspecialchars($userData['email']) ?>" name="email" id="email"
                placeholder="Email" required>
            <hr>
            <label for="">Senha</label>
            <input type="password" name="senha" value="<?= htmlspecialchars($userData['senha']) ?>" id="senha"
                placeholder="Senha" required>
            <hr>
            <label for="">Telefone</label>
            <input type="tel" name="telefone" value="<?= htmlspecialchars($userData['telefone']) ?>" id="telefone"
                placeholder="Telefone" required>
            <hr>
            <label for="">DDD</label>
            <input type="number" value="<?= htmlspecialchars($userData['ddd']) ?>" name="ddd" id="ddd" placeholder="DDD"
                required>
            <hr>
            <label for="">Endereço</label>
            <input type="text" value="<?= htmlspecialchars($userData['endereco']) ?>" name="endereco" id="endereco"
                placeholder="Endereço" required>
            <hr>
            <label for="">Data de nascimento</label>
            <input type="date" value="<?= htmlspecialchars($userData['data_nascimento']) ?>" name="data_nascimento"
                id="data_nascimento" required>
            <hr>
            <label for="">CNH</label>
            <input type="number" value="<?= htmlspecialchars($userData['cnh']) ?>" name="cnh" id="cnh" required>

            <input type="submit" name="submit" id="submit" value="Atualizar">
        </form>
    </div>
</body>

</html>