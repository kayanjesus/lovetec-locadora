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
if (isset($_POST['delete_usuario'])) {
    $cod_cliente = $_POST['delete_usuario']; // Recebe o ID do cliente a ser excluído
    
    if (empty($cod_cliente)) {
        die("ID do cliente não fornecido.");
    }

    // Deletar da tabela Locacao
    $sqlLocacao = "DELETE FROM locacao WHERE cod_cliente = '$cod_cliente'";
    if (!mysqli_query($conexao, $sqlLocacao)) {
        die("Erro ao excluir na tabela Locacao: " . mysqli_error($conexao));
    }

    // Deletar da tabela Cliente
    $sqlCliente = "DELETE FROM cliente WHERE cod_cliente = '$cod_cliente'";
    if (mysqli_query($conexao, $sqlCliente)) {
        // Deletar da tabela Tel_cliente
        $sqlTel = "DELETE FROM Tel_cliente WHERE cod_telcliente = (SELECT cod_telcliente FROM cliente WHERE cod_cliente = '$cod_cliente')";
        if (mysqli_query($conexao, $sqlTel)) {
            // Deletar da tabela Endereco_cliente
            $sqlEndereco = "DELETE FROM Endereco_cliente WHERE cod_endereco = (SELECT cod_endereco FROM cliente WHERE cod_cliente = '$cod_cliente')";
            if (mysqli_query($conexao, $sqlEndereco)) {
                // Deletar da tabela Usuario
                $sqlUsuario = "DELETE FROM Usuario WHERE cod_usuario = (SELECT cod_usuario FROM cliente WHERE cod_cliente = '$cod_cliente')";
                if (mysqli_query($conexao, $sqlUsuario)) {
                    // Redireciona para a tela de clientes após a exclusão
                    header('Location: ../tela-clientes.php');
                    exit();
                } else {
                    die("Erro ao excluir na tabela Usuario: " . mysqli_error($conexao));
                }
            } else {
                die("Erro ao excluir na tabela Endereco_cliente: " . mysqli_error($conexao));
            }
        } else {
            die("Erro ao excluir na tabela Tel_cliente: " . mysqli_error($conexao));
        }
    } else {
        die("Erro ao excluir na tabela Cliente: " . mysqli_error($conexao));
    }
} else {
    echo "ID do cliente não fornecido.";
}
?>