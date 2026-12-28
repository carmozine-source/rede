<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../conexao.php');

$membro_id = $_SESSION['membro_id'] ?? 1;
$mesSelecionado = $_GET['mes'] ?? null;
$anoAtual = date('Y');
$visitas = [];

if ($mesSelecionado) {
    $query = $pdo->prepare("SELECT * FROM visitas_membro 
        WHERE membro_id = :membro_id AND MONTH(data) = :mes AND YEAR(data) = :ano 
        ORDER BY data DESC");
    $query->execute([
        ':membro_id' => $membro_id,
        ':mes' => $mesSelecionado,
        ':ano' => $anoAtual
    ]);
    $visitas = $query->fetchAll(PDO::FETCH_ASSOC);
}

// Calcular total de visitas e total negociado
$totalVisitas = count($visitas);
$totalNegociacoes = 0;
$valorTotalNegociado = 0;

foreach ($visitas as $v) {
    $valor = floatval($v['valor_negociado']);
    if ($valor > 0) {
        $totalNegociacoes++;
        $valorTotalNegociado += $valor;
    }
}
?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Registro de Visitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    .btn-rede {
        background-color: #FFC200;
        color: #fff;
        border-radius: 0px;
        width: auto;
        padding: 15px 30px;
    }
    .btn-rede:hover {
        background-color: #000;
        color: #fff;
        border: 1px solid #000000;
    }
    .titulo {
        background-color: #ffffff;
        padding: 15px;
        display: flex;
        justify-content: left;
        align-items: center;
        border-left: 10px solid #ffc107;
    }

    /* Ajuste de gráficos menores */
    #graficoVisitas, #graficoValorNegociado {
        max-width: 350px;
        max-height: 250px;
        margin: 0 auto;
        display: block;
    }

    .somatoria {
        text-align: center;
        font-weight: bold;
        margin-top: 10px;
        font-size: 1.1rem;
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
<div class="container py-4">

<h4 class="titulo"><strong>Negócios Realizados</strong></h4>
<form method="GET" class="mb-3">
    <input type="hidden" name="pagina" value="visita-mes">
    <label class="form-label">Selecionar Mês</label>
    <select name="mes" class="form-select" onchange="this.form.submit()" style="width: auto;">
        <option value="">-- Escolha um mês --</option>
        <?php 
            $meses = [
                '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
                '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
                '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro'
            ];
            foreach ($meses as $num => $nome): 
        ?>
            <option value="<?= $num ?>" <?= $mesSelecionado == $num ? 'selected' : '' ?>>
                <?= $nome ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if ($mesSelecionado): ?>
    <?php if (count($visitas)): ?>

        <!-- GRÁFICOS -->
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <canvas id="graficoVisitas"></canvas>
                <p class="somatoria">Total de Visitas: <?= $totalVisitas ?></p>
                <p class="somatoria">Negociações Realizadas: <?= $totalNegociacoes ?></p>
            </div>
            <div class="col-md-6 text-center">
                <canvas id="graficoValorNegociado"></canvas>
                
                <p class="somatoria">Valor Total Negociado (R$) <?= number_format($valorTotalNegociado, 2, ',', '.') ?></p>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const ctx1 = document.getElementById('graficoVisitas').getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Visitas Totais', 'Negociações Realizadas'],
                datasets: [{
                    data: [<?= $totalVisitas ?>, <?= $totalNegociacoes ?>],
                    backgroundColor: ['#0d6efd', '#198754']
                }]
            },
            options: { responsive: true }
        });

        const valorNegociado = <?= number_format($valorTotalNegociado, 2, '.', '') ?>;

        // Gráfico de Valor Negociado sem limite
        const ctx2 = document.getElementById('graficoValorNegociado').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Negociado'],
                datasets: [{
                    data: [valorNegociado],
                    backgroundColor: ['#6f42c1']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let valor = context.raw.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                                return `Negociado: ${valor}`;
                            }
                        }
                    }
                }
            }
        });
        </script>

        <!-- TABELA -->
        <table class="table table-bordered mt-5">
            <img src="../assets/img/logo-rede-peb.png" class="mt-5">
            <h4 class="mt-5 mb-2"><strong>RELATÓRIO</strong></h4>
            <thead class="table-light">
                <tr>
                    <th>Data</th>
                    <th>Empresa</th>
                    <th>Valor (R$)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($visitas as $v): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($v['data'])) ?></td>
                        <td><?= htmlspecialchars($v['empresa_visitada']) ?></td>
                        <td><?= number_format($v['valor_negociado'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>
        <div class="alert alert-danger">-- ATENÇÃO -- Nenhuma visita registrada neste mês.</div>
    <?php endif; ?>
<?php endif; ?>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
