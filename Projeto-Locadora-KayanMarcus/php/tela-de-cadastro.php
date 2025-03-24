<!DOCTYPE html>
<html lang="en">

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
</head>

<body>
    <div class="login-container">
        <h1>Cadastro</h1>
        <label for="">Nome completo</label>
        <input type="text" name="nome" id="nome" placeholder="Nome Completo" required>
        <br>
        <br>
        <label for="">Email</label>
        <input type="email" name="email" id="email" placeholder="Email" required>
        <br>
        <br>
        <label for="">Telefone</label>
        <input type="tel" name="telefone" id="telefone" placeholder="Telefone" required>
        <br>
        <br>
        <label for="">Cidade</label>
        <input type="tel" name="cidade" id="cidade" placeholder="Telefone" required>
        <br>
        <br>
        <label for="">Data nasc</label>
        <input type="date" name="data_nascimento" id="data_nascimento" required>
        <br>
        <br>
        <button>Enviar</button>
        <br>
        <br>
        <a href="tela-de-login.php">Já tem uma conta? Entre com ela aqui!</a>
    </div>
</body>

</html>
<?php ?>