<?php 
include_once('../config.php'); // Certifique-se de que o arquivo de configuração está correto.

if(isset($_GET['id'])) { // Verifica se o ID foi passado via GET
    $cod_usuario = mysqli_real_escape_string($conexao, $_GET['id']); // Escapa o valor para evitar injeção SQL
    $sql = "
 SELECT 
    Usuario.nome,
    Usuario.cod_usuario,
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
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizualizar de Usuário</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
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

        <h1><i class="bi bi-eye"></i>Visualizar Usuário</h1>
        <label for="">Codigo Cliente:</label>
        <p><?= htmlspecialchars($userData['cod_usuario']) ?></p>
        <hr>
        <label for="">Nome completo:</label>
        <p><?= htmlspecialchars($userData['nome']) ?></p>


        <hr>

        <label for="">Email:</label>
        <p><?= htmlspecialchars($userData['email']) ?></p>

        <hr>

        <label for="">Senha:</label>
        <p><?= htmlspecialchars($userData['senha']) ?></p>

        <hr>

        <label for="">Telefone:</label>
        <p><?= htmlspecialchars($userData['telefone']) ?></p>

        <hr>

        <label for="">DDD:</label>
        <p><?= htmlspecialchars($userData['ddd']) ?></p>

        <hr>

        <label for="">Endereço:</label>
        <p><?= htmlspecialchars($userData['endereco']) ?></p>

        <hr>

        <label for="">Data de nascimento:</label>
        <p><?= htmlspecialchars($userData['data_nascimento']) ?></p>

        <hr>

        <label for="">CNH:</label>
        <p><?= htmlspecialchars($userData['cnh']) ?></p>
        <br>
    </div>
</body>

</html>