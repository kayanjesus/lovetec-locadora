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


include_once('../../config.php');


if (!isset($conexao)) {
    die("Erro: Conexão com o banco de dados não foi estabelecida.");
}

if (isset($_POST['delete_locadora'])) {
    // Obtém o ID da locadora a ser excluída
    $cod_locadora = $_POST['delete_locadora'];

    // Prepara e executa a exclusão no banco de dados
    $sql = "DELETE FROM locadora WHERE cod_locadora = ?";

    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("i", $cod_locadora);
        if ($stmt->execute()) {
            // Redireciona após a exclusão
            header('Location: ../tela-locadora.php');
        } else {
            echo "Erro ao excluir locadora: " . $stmt->error;
        }
    } else {
        echo "Erro ao preparar a consulta: " . $conexao->error;
    }
}
?>