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
    <title>Lista de Locações</title>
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
            <h2 class="titulo-tabela"><i class="bi bi-list-nested"></i> Lista de Locações <i
                    class="bi bi-calendar-check-fill"></i></h2>
            <a href="create/locacoes-create.php" class="btn-adicionar"><i class="bi bi-plus-square"></i> Adicionar
                Locação</a>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Veículo</th>
                        <th scope="col">Cliente</th>
                        <th scope="col">Data da Locação</th>
                        <th scope="col">Data de Devolução</th>
                        <th scope="col">Valor da Diária</th>
                        <th scope="col">Valor Final</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Verifica se a conexão é válida antes de executar a consulta
                    if (isset($conexao)) {
                        // Consulta SQL para obter as locações com dados do veículo e cliente
                        $sql = "SELECT 
                                    Locacao.cod_locacao, 
                                    Veiculo.nome AS veiculo_nome, 
                                    Cliente.nome AS cliente_nome, 
                                    Locacao.data_locacao, 
                                    Locacao.data_devolucao, 
                                    Locacao.valor_diaria, 
                                    Locacao.valor_final
                                FROM 
                                    Locacao
                                INNER JOIN Veiculo ON Locacao.cod_veiculo = Veiculo.cod_veiculo
                                INNER JOIN Cliente ON Locacao.cod_cliente = Cliente.cod_cliente";

                        $resultado = $conexao->query($sql);

                        // Verifica se existem resultados
                        if ($resultado && $resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {
                                echo "<tr>";
                                echo "<th>" . $row['cod_locacao'] . "</th>"; // Código da locação
                                echo "<th>" . $row['veiculo_nome'] . "</th>"; // Modelo do veículo
                                echo "<th>" . $row['cliente_nome'] . "</th>"; // Nome do cliente
                                echo "<th>" . $row['data_locacao'] . "</th>"; // Data da locação
                                echo "<th>" . $row['data_devolucao'] . "</th>"; // Data de devolução
                                echo "<th>" . $row['valor_diaria'] . "</th>"; // Valor da diária
                                echo "<th>" . $row['valor_final'] . "</th>"; // Valor final
                                echo "<th>
                                    <a href='read/locacoes-read.php?id=" . $row['cod_locacao'] . "'>Visualizar</a>
                                    <a href='edit/locacoes-edit.php?id=" . $row['cod_locacao'] . "'>Editar</a>
                                    <form action='delete/locacoes-delete.php' method='post' style='display:inline;'>
                                        <button type='submit' name='delete_locacao' value='" . $row['cod_locacao'] . "'>Excluir</button>
                                    </form>
                                  </th>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8'>Nenhuma locação encontrada.</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>Erro ao conectar ao banco de dados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>