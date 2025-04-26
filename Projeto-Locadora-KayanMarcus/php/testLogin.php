<!-- Lógica da avaliação se possui LOGIN ou não -->
<?php 

session_start();

// print_r($_REQUEST);
if (isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha'])) {
    // Caso o botão enviar tenha sido clicado ele acessa
    include_once('config.php');
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Verificação se o Email e Senha digitados existem na tabela usuarios
    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'";
    $result = $conexao->query($sql);

    // Verificação se o usuário existe no banco de dados
    if (mysqli_num_rows($result) < 1) {
        // Usuário não encontrado, remove as variáveis de sessão e redireciona para login
        unset($_SESSION['email']);
        unset($_SESSION['senha']);
        header('Location: tela-de-login.php');
        exit();
    } else {
        // Usuário encontrado, obter os dados
        $user = mysqli_fetch_assoc($result);
        
        // Configurar variáveis de sessão
        $logado = $_SESSION['email'];
        $_SESSION['senha'] = $user['senha'];
        $_SESSION['nivel'] = $user['nivel'];

        // Verificar o nível do usuário
        if ($user['nivel'] == 2) {
            // Nível de administrador
            header('Location: tela-de-adm.php');
        } elseif ($user['nivel'] == 1) {
            // Nível de usuário comum
            header('Location: tela-inicial-usuario.php');
        } else {
            // Caso o nível não seja reconhecido, por segurança redirecionar ao login
            unset($_SESSION['email']);
            unset($_SESSION['senha']);
            unset($_SESSION['nivel']);
            header('Location: tela-de-login.php');
        }
        exit();
    }
} else {
    // Por segurança caso o botão submit não tenha sido clicado
    header('Location: tela-de-login.php');
    exit();
}

?>