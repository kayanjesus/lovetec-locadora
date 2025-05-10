<?php
session_start();

// Verifica se o formulário foi enviado e os campos não estão vazios
if (isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha'])) {
    include_once('config.php');
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Consulta para verificar se o email e a senha existem no banco de dados
    $sql = "SELECT * FROM Usuario WHERE email = '$email' AND senha = '$senha'";
    $result = $conexao->query($sql);

    if (mysqli_num_rows($result) < 1) {
        // Usuário não encontrado
        unset($_SESSION['email'], $_SESSION['senha']);
        header('Location: tela-de-login.php');
        exit();
    } else {
        // Usuário encontrado
        $user = mysqli_fetch_assoc($result);

        // Configurando variáveis de sessão
        $_SESSION['email'] = $user['email']; // Definindo o email na sessão
        $_SESSION['senha'] = $user['senha'];
        $_SESSION['nivel'] = $user['nivel'];

        // Verificar o nível do usuário e redirecionar
        if ($user['nivel'] == 2) {
            // Administrador
            header('Location: tela-de-adm.php');
        } elseif ($user['nivel'] == 1) {
            // Usuário comum
            header('Location: tela-inicial-usuario.php');
        } else {
            // Nível desconhecido
            unset($_SESSION['email'], $_SESSION['senha'], $_SESSION['nivel']);
            header('Location: tela-de-login.php');
        }
        exit();
    }
} else {
    // Caso o formulário não tenha sido enviado ou campos vazios
    header('Location: tela-de-login.php');
    exit();
}