<?php  
session_start();

// Verificação de login
if((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true)) {
    unset($_SESSION['email']);
    unset($_SESSION['senha']);
    header('Location: tela-de-login.php');
}
$logado = $_SESSION['email'];

// Inclui a conexão com o banco de dados
include_once('../config.php');

// Verifica se a conexão foi estabelecida
if (!isset($conexao)) {
    die("Erro: Conexão com o banco de dados não foi estabelecida.");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href="../../css/tela-adm-css/tela-clientes.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <a href="../tela-de-login.php"><i class="bi bi-box-arrow-left"></i> Sair</a>
    <nav>
        <ul id="menu-h">
            <li><a href="tela-clientes.php">Clientes <i class="bi bi-person-badge-fill"></i> </a></li>
            <li><a href="tela-locadora.php">Locadora <i class="bi bi-building-gear"></i></a></li>
            <li><a href="tela-veiculos.php">Veículos <i class="bi bi-car-front-fill"></i></a></li>
            <li><a href="tela-locacoes.php">Locações <i class="bi bi-calendar-check-fill"></i></a></li>
        </ul>
    </nav>

    <main>


        <div class="tabela-crud">
            <h2 class="titulo-tabela"><i class="bi bi-list-nested"></i> Lista de Clientes <i
                    class="bi bi-person-badge-fill"></i></h2>
            <a href="create/cliente-create.php" class="btn-adicionar"><i class="bi bi-plus-square"></i> Adicionar
                Cliente</a>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Data de Nascimento</th>
                        <th scope="col">Número CNH</th>
                        <th scope="col">Endereço</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Verifica se a conexão é válida antes de executar a consulta
                    if (isset($conexao)) {
                        // Consulta SQL para obter os clientes
                        $sql = "SELECT 
            Usuario.cod_usuario, Usuario.nome, Usuario.email, 
            Cliente.cod_cliente, Cliente.data_nascimento, Cliente.cnh, 
            Endereco_cliente.cod_endereco, Endereco_cliente.endereco, 
            Tel_cliente.cod_telcliente, Tel_cliente.ddd, Tel_cliente.telefone 
        FROM 
            Usuario
        INNER JOIN Cliente ON Usuario.cod_usuario = Cliente.cod_usuario
        INNER JOIN Endereco_cliente ON Cliente.cod_endereco = Endereco_cliente.cod_endereco
        INNER JOIN Tel_cliente ON Cliente.cod_telcliente = Tel_cliente.cod_telcliente"; // Substitua "clientes" pelo nome correto da tabela
                        $resultado = $conexao->query($sql);

                        // Verifica se existem resultados
                        if ($resultado && $resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {
                               
                                echo "<tr>";
                                echo "<th>" . $row['cod_cliente'] . "</th>"; // Substitua 'id' pelo nome correto do campo
                                echo "<th>" . $row['nome'] . "</th>"; // Substitua 'nome' pelo nome correto do campo
                                echo "<th>" . $row['data_nascimento'] . "</th>"; // Substitua 'data_nascimento'
                                echo "<th>" . $row['cnh'] . "</th>"; // Substitua 'numero_cnh'
                                echo "<th>" . $row['cod_endereco'] . "</th>"; // Substitua 'endereco'
                                echo "<th>" . $row['cod_telcliente'] . "</th>"; // Substitua 'telefone'
                                echo "<th>
                                    <a href='read/cliente-read.php?id=" . $row['cod_cliente'] . "'>Visualizar</a>
                                    <a href='edit/cliente-edit.php?id=" . $row['cod_cliente'] . "'>Editar</a>
                                    <form action='delete/cliente-delete.php' method='post' style='display:inline;'>
                                        <button type='submit' name='delete_usuario' value='" . $row['cod_cliente'] . "'>Excluir</button>
                                    </form>
                                  </th>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>Nenhum cliente encontrado.</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>Erro ao conectar ao banco de dados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>