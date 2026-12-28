<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../conexao.php');

if (!isset($_SESSION['membro_id'])) {
    $_SESSION['membro_id'] = 1; // Para testes
}

$membro_id = $_SESSION['membro_id'];

$mesSelecionado = $_GET['mes'] ?? null;
$anoAtual = date('Y');
$atividades = [];

if ($mesSelecionado) {
    $query = $pdo->prepare("SELECT * FROM atividades_membro 
        WHERE membro_id = :membro_id AND MONTH(data) = :mes AND YEAR(data) = :ano 
        ORDER BY data DESC");
    $query->execute([
        ':membro_id' => $membro_id,
        ':mes' => $mesSelecionado,
        ':ano' => $anoAtual
    ]);
    $atividades = $query->fetchAll(PDO::FETCH_ASSOC);

    $totalIndicacoesFeitas = 0;
    $totalIndicacoesRecebidas = 0;
    $totalConexoes = 0;
    $totalNegocios = 0;
    $totalValor = 0;

    foreach ($atividades as $a) {
        $totalIndicacoesFeitas += $a['indicacoes_feitas'];
        $totalIndicacoesRecebidas += $a['indicacoes_recebidas'];
        $totalConexoes += $a['conexoes_realizadas'];
        $totalNegocios += $a['negocios_fechados'];
        $totalValor += $a['valor_negocios_fechados'];
    }
}
?>


<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atividades do Membro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

.btn-rede{
    background-color: #FFC200;
    color: #fff;
    border-radius: 0px;
    width: auto;
    padding-left: 30px;
    padding-right: 30px;
    padding-top: 15px;
    padding-bottom: 15px;
    }

    .btn-rede:hover{
    background-color: #000;
    color: #fff;
    border: 1px solid #000000;
    }

.titulo{
background-color: #ffffff;
padding: 15px;
display: flex;
justify-content: left;
align-items: center;
border-left: 10px solid #ffc107;

}


@media (max-width: 768px) {
  .table {
    width: 100% !important;              /* Força o uso da largura do container */
    table-layout: fixed !important;      /* Faz as colunas se ajustarem proporcionalmente */
    font-size: 12px;
  }

  .table th,
  .table td {
    padding: 6px 4px;
    word-break: break-word;             /* Permite quebra de palavras longas */
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .table td a.btn {
    font-size: 10px;
    padding: 4px 6px;
  }

  .table thead th {
    white-space: nowrap;
  }
}

.table-bordered th,
.table-bordered td {
  background-color: #fff; /* fundo branco */
}

@media (max-width: 768px) {
  #graficoIndicadores,
  #graficoValor {
    max-width: 300px !important;  /* menor largura em celulares */
    width: 90vw !important;        /* largura responsiva, quase toda a tela */
    height: auto !important;       /* altura automática para manter proporção */
    margin: 0 auto;                /* centraliza o gráfico */
    display: block;
  }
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




<div class="container">

<h4 class="titulo mt-5"><strong>Atividades realizadas por Mês</strong></h4><br>
<form method="GET" class="mb-3">
    <input type="hidden" name="pagina" value="atividades">
    <label class="form-label">Selecionar Mês</label>
    <select name="mes" class="form-select" onchange="this.form.submit()" style="width: auto;">
        <option value="">-- Escolha um mês --</option>
        <?php 
        $meses = [
            '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
            '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
            '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro'
        ];
        foreach ($meses as $num => $nome): ?>
            <option value="<?= $num ?>" <?= $mesSelecionado == $num ? 'selected' : '' ?>>
                <?= $nome ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if ($mesSelecionado): ?>
    <?php if (count($atividades)): ?>

        <h5 class="mt-4 text-center">Resumo de Indicadores e Valor em Negócios Fechados</h5>
        <div class="row justify-content-center">
            
          <div class="col-md-6 text-center">
  <canvas id="graficoIndicadores"></canvas>
  <p class="fw-bold mt-2">Resumo de Indicadores</p>
</div>
<div class="col-md-6 text-center">
  <canvas id="graficoValor"></canvas>
  <p class="fw-bold mt-2">Valor em Negócios Fechados (R$)</p>
</div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <div id="area-impressao">
        <!-- Tudo que está dentro da <div class="container"> que contém os gráficos e a tabela -->

        <script>
            const ctx1 = document.getElementById('graficoIndicadores').getContext('2d');
            new Chart(ctx1, {
                type: 'doughnut',
                data: {
                    labels: ['Indicações Feitas', 'Indicações Recebidas', 'Conexões', 'Negócios Fechados'],
                    datasets: [{
                        data: [<?= $totalIndicacoesFeitas ?>, <?= $totalIndicacoesRecebidas ?>, <?= $totalConexoes ?>, <?= $totalNegocios ?>],
                        backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545']
                    }]
                },
                options: { responsive: true }
            });

            const ctx2 = document.getElementById('graficoValor').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Preenchido', 'Restante'],
                    datasets: [{
                        data: [<?= number_format($totalValor, 2, '.', '') ?>, <?= 500000 - $totalValor ?>],
                        backgroundColor: ['#6f42c1', '#e0e0e0']
                    }]
                },
                options: {
                    cutout: '70%',
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let valor = context.raw.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                                    return `${context.label}: ${valor}`;
                                }
                            }
                        }
                    }
                }
            });
        </script>

        <table class="table table-bordered mt-5">
        <img src="../assets/img/logo-rede-peb.png" class="mt-5">
           
            <h4 class="mt-5 mb-2"><strong>RELATÓRIO</strong></h4>
            
            <thead class="table-light">
                <tr>
                    <th>Data</th>
                    <th>Indicações Recebidas</th>
                    <th>Indicações Feitas</th>
                    <th>Conexões</th>
                    <th>Negócios Fechados</th>
                    <th>Valor (R$)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atividades as $row): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['data'])) ?></td>
                        <td><?= $row['indicacoes_recebidas'] ?></td>
                        <td><?= $row['indicacoes_feitas'] ?></td>
                        <td><?= $row['conexoes_realizadas'] ?></td>
                        <td><?= $row['negocios_fechados'] ?></td>
                        <td><?= number_format($row['valor_negocios_fechados'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>
        <div class="alert alert-warning">Nenhuma atividade registrada neste mês.</div>
    <?php endif; ?>
<?php endif; ?>
<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>
    </div> <!-- Fim da #area-impressao -->


    <div class="container mt-5 mb-5">
    <button class="btn btn-rede mb-3" onclick="imprimirAtividades()">Imprimir Página</button>
    </div>

    </div>



 

    <script>
function imprimirAtividades() {
    const areaImpressao = document.getElementById('area-impressao').innerHTML;
    const janelaImpressao = window.open('', '', 'width=800,height=600');
    janelaImpressao.document.write('<html><head><title>Imprimir Atividades</title>');
    janelaImpressao.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.min.css" rel="stylesheet">');
    janelaImpressao.document.write('</head><body>');
    janelaImpressao.document.write(areaImpressao);
    janelaImpressao.document.write('</body></html>');
    janelaImpressao.document.close();
    janelaImpressao.focus();
    janelaImpressao.print();
    janelaImpressao.close();
}
</script>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
