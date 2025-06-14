<?php  
session_start();

// Verificação de login
if ((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true)) {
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
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Veículos</title>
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
            <h2 class="titulo-tabela"><i class="bi bi-list-nested"></i> Lista de Veículos <i
                    class="bi bi-car-front-fill"></i></h2>
            <a href="create/veiculo-create.php" class="btn-adicionar"><i class="bi bi-plus-square"></i> Adicionar
                Veículo</a>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Placa</th>
                        <th scope="col">Valor Diária</th>
                        <th scope="col">Ano de Fabricação</th>
                        <th scope="col">Cor</th>
                        <th scope="col">Modelo</th>
                        <th scope="col">Locadora</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Verifica se a conexão é válida antes de executar a consulta
                    if (isset($conexao)) {
                        // Consulta SQL para obter os veículos
                        $sql = "SELECT 
                            veiculo.cod_veiculo, veiculo.nome, veiculo.placa, veiculo.valor_diaria, 
                            veiculo.ano_fabricacao, veiculo.cor, veiculo.modelo, 
                            locadora.nome AS locadora_nome 
                        FROM 
                            veiculo
                        INNER JOIN locadora ON veiculo.cod_locadora = locadora.cod_locadora"; 
                        $resultado = $conexao->query($sql);

                        // Verifica se existem resultados
                        if ($resultado && $resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {
                                echo "<tr>";
                                echo "<th>" . $row['cod_veiculo'] . "</th>"; 
                                echo "<th>" . $row['nome'] . "</th>";
                                echo "<th>" . $row['placa'] . "</th>";
                                echo "<th>" . $row['valor_diaria'] . "</th>";
                                echo "<th>" . $row['ano_fabricacao'] . "</th>";
                                echo "<th>" . $row['cor'] . "</th>";
                                echo "<th>" . $row['modelo'] . "</th>";
                                echo "<th>" . $row['locadora_nome'] . "</th>";
                                echo "<th>
                                    <a href='read/veiculo-read.php?id=" . $row['cod_veiculo'] . "'>Visualizar</a>
                                    <a href='edit/veiculo-edit.php?id=" . $row['cod_veiculo'] . "'>Editar</a>
                                    <form action='delete/veiculo-delete.php' method='post' style='display:inline;'>
                                        <button type='submit' name='delete_veiculo' value='" . $row['cod_veiculo'] . "'>Excluir</button>
                                    </form>
                                  </th>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9'>Nenhum veículo encontrado.</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>Erro ao conectar ao banco de dados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>