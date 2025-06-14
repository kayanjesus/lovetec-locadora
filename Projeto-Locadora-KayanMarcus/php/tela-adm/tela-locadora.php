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
    <title>Lista de Locadoras</title>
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
            <h2 class="titulo-tabela"><i class="bi bi-list-nested"></i> Lista de Locadoras <i
                    class="bi bi-building-gear"></i></h2>
            <a href="create/locadora-create.php" class="btn-adicionar"><i class="bi bi-plus-square"></i> Adicionar
                Locadora</a>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Nome</th>
                        <th scope="col">CNPJ</th>
                        <th scope="col">Endereço</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Verifica se a conexão é válida antes de executar a consulta
                    if (isset($conexao)) {
                        // Consulta SQL para obter os dados das locadoras diretamente da tabela Locadora
                        $sql = "SELECT cod_locadora, nome, cnpj, endereco, ddd, telefone FROM locadora";
                        
                        $resultado = $conexao->query($sql);

                        // Verifica se existem resultados
                        if ($resultado && $resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {
                                echo "<tr>";
                                echo "<th>" . $row['cod_locadora'] . "</th>";
                                echo "<th>" . $row['nome'] . "</th>";
                                echo "<th>" . $row['cnpj'] . "</th>";
                                echo "<th>" . $row['endereco'] . "</th>";
                                echo "<th>" . '(' . $row['ddd'] . ') ' . $row['telefone'] . "</th>";
                                echo "<th>
                                        <a href='read/locadora-read.php?id=" . $row['cod_locadora'] . "'>Visualizar</a>
                                        <a href='edit/locadora-edit.php?id=" . $row['cod_locadora'] . "'>Editar</a>
                                        <form action='delete/locadora-delete.php' method='post' style='display:inline;'>
                                            <button type='submit' name='delete_locadora' value='" . $row['cod_locadora'] . "'>Excluir</button>
                                        </form>
                                    </th>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Nenhuma locadora encontrada.</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Erro ao conectar ao banco de dados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>