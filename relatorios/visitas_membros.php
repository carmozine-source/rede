<?php
require_once(__DIR__ . '/../conexao.php');

$mesSelecionado = isset($_GET['mes']) ? (int)$_GET['mes'] : null;
$anoAtual = date('Y');

/*
  Atualizado: removida a coluna houve_negociacao
  - Total de visitas = COUNT(vm.id)
  - Valor negociado = SUM(vm.valor_negociado) quando vm.valor_negociado > 0
*/
$sqlAtividades = "
SELECT 
    g.nome AS grupo,
    COUNT(vm.id) AS total_visitas,
    SUM(
        CASE 
            WHEN vm.valor_negociado > 0 
            THEN vm.valor_negociado
            ELSE 0 
        END
    ) AS valor_negociado
FROM grupos g
LEFT JOIN membros m 
    ON g.id = m.grupo_id
LEFT JOIN visitas_membro vm 
    ON vm.membro_id = m.id
    AND (:mes IS NULL OR (MONTH(vm.data) = :mes AND YEAR(vm.data) = :ano))
GROUP BY g.id
ORDER BY g.nome
";

$stmt = $pdo->prepare($sqlAtividades);
$stmt->bindParam(':mes', $mesSelecionado, PDO::PARAM_INT);
$stmt->bindParam(':ano', $anoAtual, PDO::PARAM_INT);
$stmt->execute();

$dadosAtividades = [];
$temDados = false;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $totalVisitas = (int)$row['total_visitas'];
    $valorNegociado = (float)$row['valor_negociado'];

    if ($totalVisitas > 0 || $valorNegociado > 0) {
        $temDados = true;
    }

    $dadosAtividades[] = [
        'nome' => $row['grupo'],
        'dados' => [
            'Total de Visitas' => $totalVisitas,
            'Valor Negociado' => $valorNegociado
        ]
    ];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório de Visitas por Grupo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.card canvas {
  width: 150px !important;
  height: 150px !important;
  margin: 0 auto;
  display: block;
}
.card {
  min-height: 280px;
  border: 0;
  border-radius: 5px;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}
.titulo {
  background-color: #fff;
  padding: 15px;
  border-left: 10px solid #ffc107;
}
@media print {
  canvas { display: none !important; }
  #tabela-impressao { display: block !important; }
  body * { visibility: hidden; }
  #tabela-impressao, #tabela-impressao * { visibility: visible; }
  button { display: none !important; }
}
.btn-rede {
  background-color: #FFC200;
  color: #fff;
  border-radius: 0;
  padding: 15px 30px;
}
.btn-rede:hover {
  background-color: #000;
  color: #fff;
}
.agencia {
  color: #f39200;
  text-decoration: none;
  font-weight: 800;
}
</style>
</head>

<body>

<div class="container mt-5">
  <h4 class="titulo fw-bold mb-4">Negócios Realizados por Grupo 23</h4>

  <!-- Filtro de mês -->
  <form method="get" class="mb-4">
    <input type="hidden" name="pagina" value="<?= htmlspecialchars($_GET['pagina'] ?? 'visitas') ?>">

    <div class="row">
      <div class="col-md-4">
        <label class="form-label fw-bold">Selecione o mês:</label>
        <select name="mes" class="form-select" onchange="this.form.submit()">
          <option value="">-- Escolha um mês --</option>
          <?php
          $meses = [
            '01'=>'Janeiro','02'=>'Fevereiro','03'=>'Março','04'=>'Abril',
            '05'=>'Maio','06'=>'Junho','07'=>'Julho','08'=>'Agosto',
            '09'=>'Setembro','10'=>'Outubro','11'=>'Novembro','12'=>'Dezembro'
          ];
          foreach ($meses as $num => $nome):
          ?>
            <option value="<?= $num ?>" <?= str_pad($mesSelecionado,2,'0',STR_PAD_LEFT)===$num?'selected':'' ?>>
              <?= $nome ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </form>

  <?php if (!$temDados): ?>
    <div class="alert alert-danger">Nenhuma visita registrada neste mês.</div>
  <?php else: ?>

  <div class="row g-4">
  <?php foreach ($dadosAtividades as $grupoIndex => $grupo): ?>
    <div class="col-12 col-lg-6">
      <div class="card shadow-sm p-3">
        <h5 class="fw-bold border-bottom pb-2 mb-3"><?= htmlspecialchars($grupo['nome']) ?></h5>

        <div class="row g-3">
          <?php
          $cores = ['#0d6efd','#20c997'];
          $i = 0;
          foreach ($grupo['dados'] as $nome => $valor):
            $graficoId = "grafico_{$grupoIndex}_".preg_replace('/[^a-zA-Z0-9]/','',$nome);
            $cor = $cores[$i % 2];
          ?>
            <div class="col-6 text-center">
              <div class="card p-2" style="border:1px solid <?= $cor ?>;">
                <canvas id="<?= $graficoId ?>"></canvas>
                <div class="fw-bold mt-2"><?= $nome ?></div>
                <div class="fw-semibold mt-2 text-white" style="background:<?= $cor ?>; padding:6px; border-radius:6px;">
                  <?= $nome === 'Valor Negociado'
                      ? 'R$ '.number_format($valor,2,',','.')
                      : $valor ?>
                </div>
              </div>
            </div>
          <?php $i++; endforeach; ?>
        </div>

        <!-- Botão para relatório detalhado do grupo -->
        <div class="mt-3 text-center">
          <a href="?pagina=relatorio_grupo&grupo=<?= urlencode($grupo['nome']) ?>&mes=<?= $mesSelecionado ?>" class="btn btn-sm btn-primary mt-2">
    Ver detalhes
</a>

        </div>

      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
</div>


<script>
const dadosAtividades = <?= json_encode($dadosAtividades) ?>;
const cores = ['#0d6efd','#20c997'];

dadosAtividades.forEach((grupo, gIndex) => {
  Object.entries(grupo.dados).forEach(([nome, valor], i) => {
    const ctx = document.getElementById(
      `grafico_${gIndex}_${nome.replace(/[^a-zA-Z0-9]/g,'')}`
    );

    new Chart(ctx, {
      type: 'doughnut',
      data: {
        datasets: [{
          data: [valor, Math.max(1, valor * 0.1)],
          backgroundColor: [cores[i % 2], '#e9ecef'],
          borderWidth: 0
        }]
      },
      options: {
        cutout: '70%',
        plugins: { legend: { display: false } }
      }
    });
  });
});
</script>

<!-- Tabela impressão -->
<div id="tabela-impressao" class="d-none d-print-block mt-4">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Grupo</th>
        <th>Total de Visitas</th>
        <th>Valor Negociado</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($dadosAtividades as $grupo): ?>
        <tr>
          <td><?= $grupo['nome'] ?></td>
          <td><?= $grupo['dados']['Total de Visitas'] ?></td>
          <td>R$ <?= number_format($grupo['dados']['Valor Negociado'],2,',','.') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="container mt-5 mb-5">
  <button class="btn btn-rede" onclick="window.print()">Imprimir Relatório</button>
</div>

<div class="container text-center mb-5">
  Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a>
</div>

</body>
</html>
