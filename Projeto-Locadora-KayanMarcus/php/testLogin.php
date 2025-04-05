<!-- Lógica da avaliação se possui LOGIN ou não -->
<?php 

    session_start();
    // print_r($_REQUEST);
    if(isset($_POST['submit'])&& !empty($_POST['email'] && !empty($_POST['senha'])))
    {
        // Caso o botão enviar tenha sido clicado ele acessa
        include_once('config.php');
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // print_r('Email: ' . $email);
        // print_r('<br>');
        // print_r('Senha: ' . $senha);
        
        // Verificação se o Email e Senha digitados existem na tabela usuarios
        $sql = "SELECT * FROM usuarios WHERE email = '$email' and senha = '$senha'";
        
        $result = $conexao->query($sql);

        // print_r($result);
        // print_r($sql);

        
        // Verificação se atráves do número de colunas encontradas, o usuario existe ou não no banco
        if(mysqli_num_rows($result) < 1)
        {
            unset($_SESSION['email']);
            unset($_SESSION['senha']);
            header('Location: tela-de-login.php');
        }
        else
        {
            $_SESSION['email'] = $email;
            $_SESSION['senha'] = $senha;
            header('Location: tela-inicial-usuario.php');
        }
    }
    else
    {
        // Por segurança caso não tenha sido clicado o botão submit ele não acessa nem mesmo pela url. 
        header('Location: tela-de-login.php');
    }

?>