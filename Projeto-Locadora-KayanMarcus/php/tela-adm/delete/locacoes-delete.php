<?php
// Inicia a sessão
session_start();

// Verificação de login
if ((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true)) {
    unset($_SESSION['email']);
    unset($_SESSION['senha']);
    header('Location: tela-de-login.php');
}
$logado = $_SESSION['email'];


include_once('../../config.php');


if (!isset($conexao)) {
    die("Erro: Conexão com o banco de dados não foi estabelecida.");
}


if (isset($_POST['delete_locacao'])) {
    $cod_locacao = $_POST['delete_locacao']; 
    
    if (empty($cod_locacao)) {
        die("ID da locação não fornecido.");
    }

    // Deletar da tabela Locacao
    $sqlLocacao = "DELETE FROM locacao WHERE cod_locacao = '$cod_locacao'";
    if (mysqli_query($conexao, $sqlLocacao)) {
        // Redireciona para a tela de locações após a exclusão
        header('Location: ../tela-locacoes.php');
        exit();
    } else {
        die("Erro ao excluir na tabela Locacao: " . mysqli_error($conexao));
    }
} else {
    echo "ID da locação não fornecido.";
}
?>