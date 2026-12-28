<?php
require_once(__DIR__ . '/../conexao.php');

$mesSelecionado = isset($_GET['mes']) ? (int)$_GET['mes'] : null;
$anoAtual = date('Y');

$sqlAtividades = "SELECT 
                    g.nome AS grupo,
                    SUM(COALESCE(am.indicacoes_recebidas, 0)) AS indicacoes_recebidas,
                    SUM(COALESCE(am.indicacoes_feitas, 0)) AS indicacoes_feitas,
                    SUM(COALESCE(am.conexoes_realizadas, 0)) AS conexoes_realizadas,
                    SUM(COALESCE(am.negocios_fechados, 0)) AS negocios_fechados,
                    LEAST(SUM(COALESCE(am.valor_negocios_fechados, 0)), 500000) AS valor_negocios_fechados
                  FROM grupos g
                  LEFT JOIN membros m ON g.id = m.grupo_id
                  LEFT JOIN atividades_membro am ON m.id = am.membro_id 
                      AND MONTH(am.data) = :mes AND YEAR(am.data) = :ano
                  GROUP BY g.id";

$stmtAtividades = $pdo->prepare($sqlAtividades);
$stmtAtividades->bindParam(':mes', $mesSelecionado, PDO::PARAM_INT);
$stmtAtividades->bindParam(':ano', $anoAtual, PDO::PARAM_INT);
$stmtAtividades->execute();

$dadosAtividades = [];
$temDados = false;

$maximos = [
    'Indicações Recebidas' => 0,
    'Indicações Feitas' => 0,
    'Conexões Realizadas' => 0,
    'Negócios Fechados' => 0,
    'Valor dos Negócios' => 0
];

while ($row = $stmtAtividades->fetch(PDO::FETCH_ASSOC)) {
    $dados = [
        'Indicações Recebidas' => (int)$row['indicacoes_recebidas'],
        'Indicações Feitas' => (int)$row['indicacoes_feitas'],
        'Conexões Realizadas' => (int)$row['conexoes_realizadas'],
        'Negócios Fechados' => (int)$row['negocios_fechados'],
        'Valor dos Negócios' => (float)$row['valor_negocios_fechados']
    ];

    foreach ($dados as $valor) {
        if ($valor > 0) {
            $temDados = true;
            break;
        }
    }

    foreach ($dados as $atividade => $valor) {
        if ($valor > $maximos[$atividade]) {
            $maximos[$atividade] = $valor;
        }
    }

    $dadosAtividades[] = [
        'nome' => $row['grupo'],
        'dados' => $dados
    ];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatório de Membros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .card canvas {
      width: 150px !important;
      height: 150px !important;
      margin: 0 auto;
      background-color: transparent !important;
      border-radius: 50%;
      display: block;
    }

    .canvas-wrapper {
      width: 130px;
      height: 130px;
      margin: 0 auto;
      position: relative;
    }

    .canvas-wrapper canvas {
      width: 100% !important;
      height: 100% !important;
      background-color: transparent !important;
      display: block;
    }

    .card {
      min-height: 280px;
      border: 0;
      border-radius: 5px;
      padding: 1rem;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card h6 {
      font-weight: bold;
      font-size: 1rem;
      color: #333;
    }

    .row > h4 {
      margin-bottom: 1rem;
    }

    .titulo {
      background-color: #ffffff;
      padding: 15px;
      display: flex;
      justify-content: left;
      align-items: center;
      border-left: 10px solid #ffc107;
    }


  @media print {
    canvas, .chartjs-render-monitor {
      display: none !important;
    }
    #tabela-impressao {
      display: block !important;
    }
    button {
      display: none !important;
    }
  }

  @media print {
  body * {
    visibility: hidden;
  }

  #tabela-impressao, #tabela-impressao * {
    visibility: visible;
  }

  #tabela-impressao {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
  }
}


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

<div id="conteudo-geral">
  <div class="container mt-4 content" id="content">

    <h4 class="fw-bold mb-4 titulo">Atividades dos Membros por Grupo</h4>

    <!-- Seletor de mês (sempre visível) -->
    <form method="get" class="mb-4">
  <input type="hidden" name="pagina" value="atividades">
  <div class="row">
    <div class="col-md-4">
      <label for="mes" class="form-label fw-bold">Selecione o mês:</label>
      <select name="mes" id="mes" class="form-select" onchange="this.form.submit()">
        <option value="">-- Escolha um mês --</option>
        <?php 
          $meses = [
              '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
              '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
              '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro'
          ];

          foreach ($meses as $num => $nome): 
        ?>
            <option value="<?= $num ?>" <?= str_pad($mesSelecionado, 2, '0', STR_PAD_LEFT) == $num ? 'selected' : '' ?>>
                <?= $nome ?>
            </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
</form>

    <?php if (is_null($mesSelecionado)): ?>
      <div class="alert alert-info text-center mt-4">
        Selecione um mês para visualizar os dados.
      </div>
    <?php endif; ?>

    <?php if ($mesSelecionado): ?>
      <?php if ($temDados): ?>

        <?php foreach ($dadosAtividades as $grupoIndex => $grupo): ?>
          <div class="mb-4">
            <h5 class="fw-bold border-bottom pb-2 mb-3"><?= htmlspecialchars($grupo['nome']) ?></h5>
            <div class="row g-4">
              <?php 
              $cores = ['#0d6efd', '#6610f2', '#20c997', '#ffc107', '#dc3545'];
              $i = 0;
              foreach ($grupo['dados'] as $nomeAtividade => $valor): 
                $graficoId = "graficoAtividade_{$grupoIndex}_" . preg_replace('/[^a-zA-Z0-9]/', '', $nomeAtividade);
                $cor = $cores[$i % count($cores)];
              ?>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center">
                  <div class="card p-2" style="border: 1px solid <?= $cor ?>">
                    <canvas id="<?= $graficoId ?>"></canvas>
                    <div class="mt-3"><?= htmlspecialchars($nomeAtividade) ?></div>
                    <div class="fw-semibold mt-3" style="background-color: <?= $cor ?>; padding: 8px; border-radius: 8px; color: #ffffff;">
                      <?php if ($nomeAtividade === 'Valor dos Negócios'): ?>
                        R$ <?= number_format($valor, 2, ',', '.') ?>
                      <?php else: ?>
                        <?= $valor ?>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php $i++; endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <script>
          const dadosAtividades = <?= json_encode($dadosAtividades) ?>;
          const cores = ['#0d6efd', '#6610f2', '#20c997', '#ffc107', '#dc3545'];

          const limitesFixos = {
            'Indicações Recebidas': 100,
            'Indicações Feitas': 100,
            'Conexões Realizadas': 100,
            'Negócios Fechados': 100,
            'Valor dos Negócios': 500000
          };

          dadosAtividades.forEach((grupo, grupoIndex) => {
            const atividades = grupo.dados;

            Object.entries(atividades).forEach(([nomeAtividade, valor], i) => {
              const graficoId = `graficoAtividade_${grupoIndex}_${nomeAtividade.replace(/[^a-zA-Z0-9]/g, '')}`;
              const ctx = document.getElementById(graficoId).getContext('2d');

              const valorMaximo = limitesFixos[nomeAtividade] || 1;
              const valorMinimoFundo = valorMaximo * 0.05;
              const valorReal = Math.min(valor, valorMaximo * 0.95);
              const valorFaltante = Math.max(valorMinimoFundo, valorMaximo - valorReal);

              new Chart(ctx, {
                type: 'doughnut',
                data: {
                  labels: ['Valor'],
                  datasets: [{
                    data: [valorReal, valorFaltante],
                    backgroundColor: [cores[i % cores.length], '#e9ecef'],
                    borderWidth: 0
                  }]
                },
                options: {
                  cutout: '70%',
                  plugins: {
                    legend: { display: false },
                    tooltip: {
                      callbacks: {
                        label: function(context) {
                          let val = context.raw;
                          if (nomeAtividade === 'Valor dos Negócios') {
                            return 'R$ ' + val.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                          }
                          return val;
                        }
                      }
                    }
                  }
                }
              });
            });
          });
        </script>



      <?php else: ?>
        <div class="alert alert-danger ">
          Nenhuma atividade registrada neste mês.
        </div>
      <?php endif; ?>
    <?php endif; ?>

  </div> <!-- Fim da div content -->
      </div>

  <?php if (!empty($dadosAtividades)): ?>
    <?php
$nomeMesSelecionado = '';
if ($mesSelecionado) {
  $mesFormatado = str_pad($mesSelecionado, 2, '0', STR_PAD_LEFT);
  $nomeMesSelecionado = $meses[$mesFormatado] . '/' . $anoAtual;
}
?>

  <div class="table-responsive d-print-block d-none mt-4" id="tabela-impressao">
  <h5 class="fw-bold">Atividades dos Membros por Grupo <?= $nomeMesSelecionado ? '– ' . $nomeMesSelecionado : '' ?></h5>

    <table class="table table-bordered">
      <thead class="table-light">
        <tr>
          <th>Grupo</th>
          <th>Indicações Recebidas</th>
          <th>Indicações Feitas</th>
          <th>Conexões Realizadas</th>
          <th>Negócios Fechados</th>
          <th>Valor dos Negócios</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($dadosAtividades as $grupo): ?>
          <tr>
            <td><?= htmlspecialchars($grupo['nome']) ?></td>
            <td><?= $grupo['dados']['Indicações Recebidas'] ?></td>
            <td><?= $grupo['dados']['Indicações Feitas'] ?></td>
            <td><?= $grupo['dados']['Conexões Realizadas'] ?></td>
            <td><?= $grupo['dados']['Negócios Fechados'] ?></td>
            <td>R$ <?= number_format($grupo['dados']['Valor dos Negócios'], 2, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>



<div class="container mt-5 mb-5">
<button class="btn btn-rede" onclick="window.print()">
Imprimir Relatório
</button>
</div>
<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

</body>
</html>
