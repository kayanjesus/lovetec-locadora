<?php 

    if(isset($_POST['submit']))
    {
        // print_r($_POST['nome']);
        // print_r('<br>');
        // print_r($_POST['email']);
        // print_r('<br>');
        // print_r($_POST['senha']);
        // print_r('<br>');
        // print_r($_POST['telefone']);
        // print_r('<br>');
        // print_r($_POST['endereco']);
        // print_r('<br>');
        // print_r($_POST['cnh']);
        // print_r('<br>');
        // print_r($_POST['data_nascimento']);
    

    include_once('config.php');

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $data_nascimento = $_POST['data_nascimento'];
    $ddd = $_POST['ddd'];
    $cnh = $_POST['cnh'];

    $sqlTel = "INSERT INTO Tel_cliente (ddd, telefone) VALUES ('$ddd', '$telefone')";
    if (mysqli_query($conexao, $sqlTel)) {
        $cod_telcliente = mysqli_insert_id($conexao); // Captura o ID gerado para Tel_cliente
    } else {
        die("Erro ao inserir na tabela Tel_cliente: " . mysqli_error($conexao));
    }

    // 1. Inserindo na tabela Usuario
    $sqlUsuario = "INSERT INTO Usuario (nome, email, senha) VALUES ('$nome', '$email', '$senha')";
    if (mysqli_query($conexao, $sqlUsuario)) {
        $cod_usuario = mysqli_insert_id($conexao); // Captura o ID gerado para Usuario
    } else {
        die("Erro ao inserir na tabela Usuario: " . mysqli_error($conexao));
    }

    // 2. Inserindo na tabela Endereco_cliente
    $sqlEndereco = "INSERT INTO Endereco_cliente (endereco, principal) VALUES ('$endereco', 1)";
    if (mysqli_query($conexao, $sqlEndereco)) {
        $cod_endereco = mysqli_insert_id($conexao); // Captura o ID gerado para Endereco_cliente
    } else {
        die("Erro ao inserir na tabela Endereco_cliente: " . mysqli_error($conexao));
    }

    // 4. Inserindo na tabela Cliente
    $sqlcliente = "
    INSERT INTO cliente (cod_endereco, cod_telcliente, cod_usuario, nome, data_nascimento, cnh) 
    VALUES ('$cod_endereco', '$cod_telcliente', '$cod_usuario', '$nome', '$data_nascimento', '$cnh')
    ";
    if (mysqli_query($conexao, $sqlcliente)) {
    header('Location: tela-de-login.php'); // Redireciona para a tela de login
    } else {
    die("Erro ao inserir na tabela Cliente: " . mysqli_error($conexao));
    }
    
    // header('Location: tela-de-login.php');
    

    // $result = mysqli_query($conexao, "INSERT INTO Usuario(nome,email,senha,telefone,cidade,data_nascimento) VALUES ('$nome', '$email', $senha, '$telefone', '$cidade', '$data_nascimento')");
    // header('Location: tela-de-login.php');
    }
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Cadastro</title>
    <link rel="stylesheet" href="../css/teladecadastro.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="tela-de-login.php" class="btn"> <i class="bi bi-box-arrow-left"></i> Voltar</a>
    <div class="login-container">
        <form action="tela-de-cadastro.php" method="POST">
            <h1>Cadastro</h1>
            <hr>
            <label for="">Nome completo</label>
            <input type="text" name="nome" id="nome" placeholder="Nome Completo" required>
            <hr>
            <label for="">Email</label>
            <input type="email" name="email" id="email" placeholder="Email" required>
            <hr>
            <label for="">Senha</label>
            <input type="password" name="senha" id="senha" placeholder="Senha" required>
            <hr>
            <label for="">Telefone</label>
            <input type="tel" name="telefone" id="telefone" placeholder="Telefone" required>
            <hr>
            <label for="">DDD</label>
            <input type="number" name="ddd" id="ddd" placeholder="ddd" required>
            <hr>
            <label for="">Endereço</label>
            <input type="text" name="endereco" id="endereco" placeholder="endereço" required>
            <hr>
            <label for="">Data de nascimento</label>
            <input type="date" name="data_nascimento" id="data_nascimento" required>
            <hr>
            <label for="">CNH</label>
            <input type="number" name="cnh" id="cnh" required>
            <hr>
            <input type="submit" name="submit" id="submit">
            <hr>
            <a href=" tela-de-login.php">Já tem uma conta? Entre com ela aqui!</a>
        </form>
    </div>
</body>

</html>