<?php
// Inicia a sessão
session_start();

// Verificação de login
if((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true)) {
    unset($_SESSION['email']);
    unset($_SESSION['senha']);
    header('Location: tela-de-login.php');
}
$logado = $_SESSION['email'];

// Inclui a conexão com o banco de dados
include_once('../../config.php');

// Verifica se a conexão foi estabelecida
if (!isset($conexao)) {
    die("Erro: Conexão com o banco de dados não foi estabelecida.");
}

// Verifica se o ID foi passado via GET
if (isset($_GET['id'])) {
    $cod_locadora = $_GET['id'];

    // Consulta para obter os dados da locadora
    $sql = "SELECT * FROM locadora WHERE cod_locadora = ?";
    
    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("i", $cod_locadora);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        // Verifica se a locadora foi encontrada
        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
        } else {
            echo "Locadora não encontrada!";
            exit;
        }
    } else {
        echo "Erro na consulta: " . $conexao->error;
        exit;
    }
}

// Verifica se o formulário de edição foi enviado
if (isset($_POST['editar_locadora'])) {
    // Obtém os dados do formulário
    $nome = $_POST['nome'];
    $cnpj = $_POST['cnpj'];
    $endereco = $_POST['endereco'];
    $ddd = $_POST['ddd'];
    $telefone = $_POST['telefone'];

    // Atualiza os dados no banco de dados
    $sql = "UPDATE locadora SET nome = ?, cnpj = ?, endereco = ?, ddd = ?, telefone = ? WHERE cod_locadora = ?";

    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("sssssi", $nome, $cnpj, $endereco, $ddd, $telefone, $cod_locadora);
        if ($stmt->execute()) {
            // Redireciona após a edição
            header('Location: ../tela-locadora.php');
        } else {
            echo "Erro ao atualizar locadora: " . $stmt->error;
        }
    } else {
        echo "Erro ao preparar a consulta: " . $conexao->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Locadora</title>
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
        <form action="locadora-edit.php?id=<?php echo $cod_locadora; ?>" method="POST">
            <h1><i class="bi bi-pencil-square"></i>Editar Locadora</h1>
            <hr>
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo $row['nome']; ?>" required><br><br>
            <hr>
            <label for="cnpj">CNPJ:</label>
            <input type="text" id="cnpj" name="cnpj" value="<?php echo $row['cnpj']; ?>" required><br><br>
            <hr>
            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco" value="<?php echo $row['endereco']; ?>" required><br><br>
            <hr>

            <label for="ddd">DDD:</label>
            <input type="text" id="ddd" name="ddd" value="<?php echo $row['ddd']; ?>" required><br><br>
            <hr>
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?php echo $row['telefone']; ?>" required><br><br>

            <button type="submit" name="editar_locadora">Atualizar</button>
        </form>

    </div>

</body>

</html>