<?php
// Inclua o arquivo de conexão
require_once(__DIR__ . '/../conexao.php');

// Função para formatar a data
function formatarData($data) {
    return date('d/m/Y', strtotime($data));
}

// Pega o mês selecionado (formato YYYY-MM)
$mesSelecionado = isset($_POST['mes']) ? $_POST['mes'] : null;

$dados = [];
if ($mesSelecionado) {
    // Preparar a consulta SQL para buscar os dados por grupo
    $sql = "
        SELECT f.data_reuniao, f.status, m.proprietario AS nome, g.nome AS grupo
        FROM frequencia f
        JOIN membros m ON f.membro_id = m.id
        JOIN grupos g ON m.grupo_id = g.id
        WHERE DATE_FORMAT(f.data_reuniao, '%Y-%m') = ?
        ORDER BY g.nome ASC, f.data_reuniao ASC, m.proprietario ASC
    ";

    // Preparar a consulta usando PDO
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$mesSelecionado]);

    // Buscar os resultados
    $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Frequência</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .btn-primary {
            background-color: #FFC200;
            color: #ffffff;
            border-radius: 0px;
            border: 0px;
        }
        .btn-primary:hover {
            background-color: rgb(255, 187, 0);
            color: #ffffff;
            border-radius: 0px;
            border: 0px;
        }
        .titulo {
            background-color: #ffffff;
            padding: 15px;
            display: flex;
            justify-content: left;
            align-items: center;
            border-left: 10px solid #ffc107;
        }

                    .agencia {
color: #f39200;
text-decoration: none;
font-weight: 800;
}

.agencia:hover{
color: #d46700
}
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="mt-5 mb-4 titulo"><strong>Relatório de Frequência por Mês</strong></h2>

    <!-- Formulário de Seleção do Mês -->
    <form method="POST" class="mb-4">
        <label for="mes">Selecione o mês:</label>
        <input type="month" name="mes" id="mes" class="form-control w-auto d-inline-block" value="<?php echo $mesSelecionado; ?>" required>
        <button type="submit" class="btn btn-primary ms-2">Filtrar</button>
    </form>

    <?php if ($mesSelecionado): ?>
        <?php if (!empty($dados)): ?>
          

            <!-- Área imprimível -->
            <div id="print-area">
                <?php
                // Organizar os dados por grupo
                $grupos = [];
                foreach ($dados as $linha) {
                    $grupos[$linha['grupo']][] = $linha;
                }

                // Exibir uma tabela para cada grupo
                foreach ($grupos as $grupo => $frequencias) {
                    echo "<h4>Grupo: <strong>" . htmlspecialchars($grupo) . "</strong></h4>";

                    echo "<table class='table table-bordered table-striped mb-5'>
                            <thead class='table-dark'>
                                <tr>
                                    <th>Nome do Membro</th>
                                    <th>Data da Reunião</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>";

                    foreach ($frequencias as $linha) {
                        echo "<tr>
                                <td>" . htmlspecialchars($linha['nome']) . "</td>
                                <td>" . formatarData($linha['data_reuniao']) . "</td>
                                <td>" . $linha['status'] . "</td>
                            </tr>";
                    }

                    echo "</tbody></table>";
                }
                ?>

                  <!-- Botão para imprimir -->
            <button class="btn btn-primary mb-3" onclick="printReport()">Imprimir Relatório</button>
            </div>
        <?php else: ?>
            <div class="alert alert-danger" role="alert">
                Nenhuma frequência registrada para este mês.
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            Selecione um mês para exibir as frequências.
        </div>
    <?php endif; ?>
</div>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

<!-- Script de impressão -->
<script>
function printReport() {
    const printContents = document.getElementById('print-area').innerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload(); // Recarrega a página após impressão
}
</script>

</body>
</html>
