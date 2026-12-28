<?php
require_once(__DIR__ . '/../conexao.php');

// Consulta: contar membros por grupo
$sql = "SELECT g.nome AS grupo, COUNT(m.id) AS total_membros
        FROM grupos g
        LEFT JOIN membros m ON g.id = m.grupo_id
        GROUP BY g.id";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$dadosGrupos = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $dadosGrupos[] = [
        'nome' => $row['grupo'],
        'quantidade' => $row['total_membros']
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


 
/* Override no canvas */
.card canvas {
  width: 150px !important;
  height: 150px !important;
  margin: 0 auto; /* centraliza */
  background-color: transparent !important;
  border-radius: 50%; /* garante a forma redonda */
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
    flex-direction: column;
    display: flex;
    justify-content: center;
    align-items: center;
    

  }

  .card h6 {
    font-weight: bold;
    font-size: 1rem;
    color: #333;
  }

/* Margem do título geral */
.row > h4 {
  margin-bottom: 1rem;
}


.titulo{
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
  <div class="row g-4">
    <h4 class="fw-bold titulo">Quantidade de Membros por Grupo</h4>
    <?php 
    $coresGrupos = ['#0d6efd', '#6610f2', '#20c997', '#ffc107', '#dc3545', '#6f42c1', '#fd7e14'];
    foreach ($dadosGrupos as $index => $grupo): 
      $cor = $coresGrupos[$index % count($coresGrupos)];
    ?>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center">
        <div class="card p-3 shadow-sm text-center" style=" border: 1px solid <?= $cor ?>">
          <h6 class="text-center mb-3 fw-bold"><?= htmlspecialchars($grupo['nome']) ?></h6>
          <div class="canvas-wrapper">
            <canvas id="grafico<?= $index ?>"></canvas>
          </div>
          <div class="fw-semibold mt-3" style="background-color: <?= $cor ?>; color: #ffffff; padding: 10px; border-radius: 8px;">
            <?= $grupo['quantidade'] ?> Membro(s)
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const dadosGrupos = <?= json_encode($dadosGrupos) ?>;
  const coresGrupos = ['#0d6efd', '#6610f2', '#20c997', '#ffc107', '#dc3545', '#6f42c1', '#fd7e14'];

  dadosGrupos.forEach((grupo, index) => {
    const ctx = document.getElementById(`grafico${index}`).getContext('2d');
    const cor = coresGrupos[index % coresGrupos.length];
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Membros'],
        datasets: [{
          data: [grupo.quantidade, Math.max(1, grupo.quantidade * 0.25)],
          backgroundColor: [cor, '#e9ecef'],
          borderWidth: 0
        }]
      },
      options: {
        cutout: '70%',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        }
      }
    });
  });
</script>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

</body>
</html>
