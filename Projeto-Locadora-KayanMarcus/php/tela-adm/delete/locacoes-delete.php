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

// Inclui a conexão com o banco de dados
include_once('../../config.php');

// Verifica se a conexão foi estabelecida
if (!isset($conexao)) {
    die("Erro: Conexão com o banco de dados não foi estabelecida.");
}

// Verifica se o formulário de exclusão foi enviado
if (isset($_POST['delete_locacao'])) {
    $cod_locacao = $_POST['delete_locacao']; // Recebe o ID da locação a ser excluída
    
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