<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../conexao.php');

// Recebe o grupo e o mês (opcional) via GET
$nome_grupo = isset($_GET['grupo']) ? $_GET['grupo'] : '';
$mes = isset($_GET['mes']) ? intval($_GET['mes']) : null;

// Busca o grupo pelo nome
$stmtGrupo = $pdo->prepare("SELECT id, nome FROM grupos WHERE nome = :nome LIMIT 1");
$stmtGrupo->execute([':nome' => $nome_grupo]);
$grupo = $stmtGrupo->fetch(PDO::FETCH_ASSOC);

if (!$grupo) {
    echo "Grupo não encontrado.";
    exit;
}

$id_grupo = $grupo['id'];

// Monta a query de visitas do grupo
$query = "SELECT 
            v.empresa, 
            v.data, 
            v.empresa_visitada, 
            v.faz_parte_rede, 
            v.valor_negociado 
          FROM visitas_membro v
          INNER JOIN membros m ON v.membro_id = m.id
          WHERE m.grupo_id = :id_grupo";

$params = [':id_grupo' => $id_grupo];

if ($mes) {
    $query .= " AND MONTH(v.data) = :mes";
    $params[':mes'] = $mes;
}

$query .= " ORDER BY v.data DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$visitas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório do Grupo <?= htmlspecialchars($grupo['nome']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.btn-rede{
    background-color: #FFC200;
    color: #fff;
    border-radius: 0px;
    width: auto;
    padding: 15px 30px;
}
.btn-rede:hover{
    background-color: #000;
    color: #fff;
    border: 1px solid #000;
}
.titulo{
    background-color: #ffffff;
    padding: 15px;
    display: flex;
    justify-content: left;
    align-items: center;
    border-left: 10px solid #ffc107;
}
.table-bordered th,
.table-bordered td {
    background-color: #fff;
}
@media (max-width: 768px) {
  .table { width: 100% !important; table-layout: fixed !important; font-size: 12px; }
  .table th, .table td { padding: 6px 4px; word-break: break-word; overflow: hidden; text-overflow: ellipsis; }
  .table td a.btn { font-size: 10px; padding: 4px 6px; }
  .table thead th { white-space: nowrap; }
}
</style>
</head>
<body>

<div class="container py-4">
   <div class="container py-4">
    <h2 class="titulo">Relatório do Grupo: <?= htmlspecialchars($grupo['nome']) ?></h2>

    <?php 
   if (!empty($visitas)) {
    $dataPrimeira = $visitas[0]['data']; // pega a data do primeiro registro
    $mesNumero = (int) date('m', strtotime($dataPrimeira));
    $ano = date('Y', strtotime($dataPrimeira));
    
    $meses = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
    ];
    
    echo "<p>Mês: " . $meses[$mesNumero] . " / $ano</p>";
}

    ?>


    <?php if (empty($visitas)): ?>
        <p>Nenhuma visita encontrada para este grupo.</p>
    <?php else: ?>
        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th>Empresa</th>
                    <th>Data</th>
                    <th>Empresa Visitada</th>
                    <th>Faz Parte da Rede</th>
                    <th>Valor Negociado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($visitas as $v): ?>
                <tr>
                    <td><?= htmlspecialchars($v['empresa']) ?></td>
                    <td><?= htmlspecialchars($v['data']) ?></td>
                    <td><?= htmlspecialchars($v['empresa_visitada']) ?></td>
                    <td><?= htmlspecialchars($v['faz_parte_rede']) ?></td>
                    <td>R$ <?= number_format($v['valor_negociado'], 2, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Botão de impressão -->
        <div class="mt-4 mb-4">
            <button class="btn btn-rede" onclick="window.print()">Imprimir Relatório</button>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
