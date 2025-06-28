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


if (isset($_POST['delete_veiculo'])) {
   
    $cod_veiculo = $_POST['delete_veiculo'];

    // Prepara e executa a exclusão no banco de dados
    $sql = "DELETE FROM Veiculo WHERE cod_veiculo = ?";

    if ($stmt = $conexao->prepare($sql)) {
        $stmt->bind_param("i", $cod_veiculo);
        if ($stmt->execute()) {
            // Redireciona após a exclusão
            header('Location: ../tela-veiculos.php');
        } else {
            echo "Erro ao excluir veículo: " . $stmt->error;
        }
    } else {
        echo "Erro ao preparar a consulta: " . $conexao->error;
    }
}
?>