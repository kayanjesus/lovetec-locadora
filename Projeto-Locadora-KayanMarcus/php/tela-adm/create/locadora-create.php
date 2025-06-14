<?php 

    if(isset($_POST['submit']))
    {
        include_once('../../config.php');

        $nome = $_POST['nome'];
        $cnpj = $_POST['cnpj'];
        $telefone = $_POST['telefone'];
        $ddd = $_POST['ddd'];
        $endereco = $_POST['endereco'];

        // Inserindo diretamente na tabela Locadora
        $sqlLocadora = "INSERT INTO Locadora (nome, cnpj, endereco, ddd, telefone) 
                        VALUES ('$nome', '$cnpj', '$endereco', '$ddd', '$telefone')";
        if (mysqli_query($conexao, $sqlLocadora)) {
            header('Location: ../tela-locadora.php'); // Redireciona para a tela de locadoras
        } else {
            die("Erro ao inserir na tabela Locadora: " . mysqli_error($conexao));
        }
    }
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Cadastro de Locadora</title>
    <link rel="stylesheet" href="../../../css/create-css/cliente-create.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-locadora.php" class="btn">Voltar</a>
    <div class="login-container">
        <form action="locadora-create.php" method="POST">
            <h1><i class="bi bi-plus-square"></i> Cadastro de Locadora</h1>
            <hr>
            <label for="">Nome da Locadora</label>
            <input type="text" name="nome" id="nome" placeholder="Nome da Locadora" required>
            <hr>

            <label for="">CNPJ</label>
            <input type="text" name="cnpj" id="cnpj" placeholder="CNPJ" required>
            <hr>


            <label for="">Telefone</label>
            <input type="tel" name="telefone" id="telefone" placeholder="Telefone" required>
            <hr>

            <label for="">DDD</label>
            <input type="number" name="ddd" id="ddd" placeholder="DDD" required>
            <hr>

            <label for="">Endereço</label>
            <input type="text" name="endereco" id="endereco" placeholder="Endereço" required>
            <hr>

            <input type="submit" name="submit" id="submit" value="Cadastrar">
        </form>
    </div>
</body>

</html>