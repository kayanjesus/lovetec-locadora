<?php
session_start();

// Estabelecendo conexão com o banco de dados
$conexao = mysqli_connect('localhost', 'root', '', 'locadora');

if (!$conexao) {
    die('Erro ao conectar com o banco de dados: ' . mysqli_connect_error());
}

// Verifica se o formulário foi enviado com os campos necessários
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['email']) && !empty($_POST['senha'])) {
    // Sanitização dos dados recebidos
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = mysqli_real_escape_string($conexao, $_POST['senha']);

    // Consulta SQL para verificar login
    $sql = "SELECT * FROM Usuario WHERE email = '$email' AND senha = '$senha'";
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Salvar os dados do usuário na sessão
        $_SESSION['email'] = $user['email'];
        $_SESSION['senha'] = $user['senha'];
        $_SESSION['nivel'] = $user['nivel'];
        $_SESSION['cod_usuario'] = $user['cod_usuario'];

        // Consulta para buscar o cod_cliente associado ao cod_usuario
        $cod_usuario = $user['cod_usuario'];
        $sql_cliente = "SELECT cod_cliente FROM Cliente WHERE cod_usuario = '$cod_usuario'";
        $result_cliente = mysqli_query($conexao, $sql_cliente);

        if ($result_cliente && mysqli_num_rows($result_cliente) > 0) {
            $clienteData = mysqli_fetch_assoc($result_cliente);
            $_SESSION['cod_cliente'] = $clienteData['cod_cliente']; // Salva o cod_cliente na sessão
        } else {
            $_SESSION['cod_cliente'] = null; // Define como null se não encontrado
        }

        // Redirecionar conforme o nível do usuário
        if ($user['nivel'] == 2) {
            header('Location: tela-de-adm.php');
        } elseif ($user['nivel'] == 1) {
            header('Location: tela-cliente/tela-inicial-usuario.php');
        } else {
            // Limpa a sessão em caso de erro no nível do usuário
            unset($_SESSION['email'], $_SESSION['senha'], $_SESSION['nivel'], $_SESSION['cod_usuario'], $_SESSION['cod_cliente']);
            header('Location: tela-de-login.php');
        }
        exit();
    } else {
        // Caso as credenciais estejam incorretas
        header('Location: tela-de-login.php?erro=1');
        exit();
    }
} else {
    // Redireciona caso o formulário não tenha sido enviado corretamente
    header('Location: tela-de-login.php?erro=2');
    exit();
}