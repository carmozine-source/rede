<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../conexao.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
$membro_id = $_SESSION['id'];

$mensagemSucesso = false;
$mensagemErro = false;

// ======================
// DELETAR ATIVIDADE
if (isset($_GET['deletar'])) {
    $delete_id = intval($_GET['deletar']);

    // Segurança: verificar se o registro pertence ao membro
    $stmt = $pdo->prepare("SELECT id FROM atividades_membro WHERE id = :id AND membro_id = :membro_id");
    $stmt->execute([':id' => $delete_id, ':membro_id' => $membro_id]);
    $existe = $stmt->fetchColumn();

    if ($existe) {
        $delStmt = $pdo->prepare("DELETE FROM atividades_membro WHERE id = :id AND membro_id = :membro_id");
        $delStmt->execute([':id' => $delete_id, ':membro_id' => $membro_id]);
        if ($delStmt->rowCount()) {
            $mensagemSucesso = "Atividade deletada com sucesso!";
        } else {
            $mensagemErro = "Erro ao deletar atividade.";
        }
    } else {
        $mensagemErro = "Atividade não encontrada ou sem permissão para deletar.";
    }
}

// ======================
// PAGINAÇÃO
$registros_por_pagina = 10;
$pagina_atual = isset($_GET['p']) && is_numeric($_GET['p']) ? (int) $_GET['p'] : 1;
if ($pagina_atual < 1) $pagina_atual = 1;

// Filtro mês/ano
$mesSelecionado = $_GET['mes'] ?? date('m');
$anoAtual = date('Y');

// Conta total de registros para o filtro
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM atividades_membro 
    WHERE membro_id = :membro_id AND MONTH(data) = :mes AND YEAR(data) = :ano");
$totalStmt->execute([
    ':membro_id' => $membro_id,
    ':mes' => $mesSelecionado,
    ':ano' => $anoAtual
]);
$total_registros = $totalStmt->fetchColumn();

$total_paginas = ceil($total_registros / $registros_por_pagina);
if ($pagina_atual > $total_paginas && $total_paginas > 0) $pagina_atual = $total_paginas;

$offset = ($pagina_atual - 1) * $registros_por_pagina;

$query = $pdo->prepare("SELECT * FROM atividades_membro 
    WHERE membro_id = :membro_id AND MONTH(data) = :mes AND YEAR(data) = :ano
    ORDER BY data DESC
    LIMIT :limit OFFSET :offset");

$query->bindValue(':membro_id', $membro_id, PDO::PARAM_INT);
$query->bindValue(':mes', $mesSelecionado, PDO::PARAM_INT);
$query->bindValue(':ano', $anoAtual, PDO::PARAM_INT);
$query->bindValue(':limit', $registros_por_pagina, PDO::PARAM_INT);
$query->bindValue(':offset', $offset, PDO::PARAM_INT);
$query->execute();

$atividades = $query->fetchAll(PDO::FETCH_ASSOC);


// Código de edição e inserção segue igual (não alterei)
$editar_id = $_GET['editar'] ?? null;
$atividadeEdit = null;

if ($editar_id) {
    $stmt = $pdo->prepare("SELECT * FROM atividades_membro WHERE id = :id AND membro_id = :membro_id");
    $stmt->execute([':id' => $editar_id, ':membro_id' => $membro_id]);
    $atividadeEdit = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$atividadeEdit) {
        $mensagemErro = "Atividade não encontrada ou você não tem permissão para editar.";
        $editar_id = null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $data = $_POST['data'] ?? null;
    $indicacoes_recebidas = intval($_POST['indicacoes_recebidas'] ?? 0);
    $indicacoes_feitas = intval($_POST['indicacoes_feitas'] ?? 0);
    $conexoes_realizadas = intval($_POST['conexoes_realizadas'] ?? 0);
    $negocios_fechados = intval($_POST['negocios_fechados'] ?? 0);
    $valor_negocios_fechados = floatval(str_replace(',', '.', $_POST['valor_negocios_fechados'] ?? 0));

    if ($id) {
        $stmt = $pdo->prepare("UPDATE atividades_membro SET
            data = :data,
            indicacoes_recebidas = :indicacoes_recebidas,
            indicacoes_feitas = :indicacoes_feitas,
            conexoes_realizadas = :conexoes_realizadas,
            negocios_fechados = :negocios_fechados,
            valor_negocios_fechados = :valor_negocios_fechados
            WHERE id = :id AND membro_id = :membro_id");
        $stmt->execute([
            ':data' => $data,
            ':indicacoes_recebidas' => $indicacoes_recebidas,
            ':indicacoes_feitas' => $indicacoes_feitas,
            ':conexoes_realizadas' => $conexoes_realizadas,
            ':negocios_fechados' => $negocios_fechados,
            ':valor_negocios_fechados' => $valor_negocios_fechados,
            ':id' => $id,
            ':membro_id' => $membro_id
        ]);
        if ($stmt->rowCount()) {
            $mensagemSucesso = "Dados atualizados com sucesso!";
            header("Location: membros_dashboard.php?pagina=indicacoes");
            exit;
        } else {
            $mensagemErro = "Nenhuma alteração foi feita ou erro na atualização.";
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO atividades_membro (
            membro_id, data, indicacoes_recebidas, indicacoes_feitas, conexoes_realizadas, negocios_fechados, valor_negocios_fechados)
            VALUES (:membro_id, :data, :indicacoes_recebidas, :indicacoes_feitas, :conexoes_realizadas, :negocios_fechados, :valor_negocios_fechados)");
        $stmt->execute([
            ':membro_id' => $membro_id,
            ':data' => $data,
            ':indicacoes_recebidas' => $indicacoes_recebidas,
            ':indicacoes_feitas' => $indicacoes_feitas,
            ':conexoes_realizadas' => $conexoes_realizadas,
            ':negocios_fechados' => $negocios_fechados,
            ':valor_negocios_fechados' => $valor_negocios_fechados
        ]);
        if ($stmt->rowCount()) {
            $mensagemSucesso = "Dados inseridos com sucesso!";
            header("Location: membros_dashboard.php?pagina=indicacoes");
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Atividades do Membro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.min.css" rel="stylesheet" />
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

.pagination .page-item .page-link {
    background-color: #FFC200;
    color: #fff;
    border: none;
    border-radius: 0;
    margin: 0 3px;
    padding: 10px 20px;
    font-weight: 500;
    transition: background-color 0.3s, color 0.3s;
}

.pagination .page-item .page-link:hover {
    background-color: #000;
    color: #fff;
    border: 1px solid #000;
}

.pagination .page-item.active .page-link {
    background-color: #000;
    color: #fff;
    border: 1px solid #000;
}

.btn-deletar {
    background-color: #dc3545;
    color: #fff;
    border-radius: 0px;
    padding: 10px 20px;
    border: none;
}

.btn-deletar:hover {
    background-color: #000;
    color: #fff;
    padding: 10px 20px;
}


.btn-editar {
    background-color: #FFC200;
    color: #fff;
    border-radius: 0px;
    padding: 10px 20px;
    border: none;
   
}

.btn-editar:hover {
    background-color: #000;
    color: #fff;
    padding: 10px 20px;
}

@media (max-width: 768px) {
  .btn-editar {
    margin-bottom: 8px; /* Espaço entre os botões apenas em telas pequenas */
  }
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
  <h4 class="titulo"><strong>Registrar Indicações</strong></h4><br><br>

  <?php if ($mensagemSucesso): ?>
    <div class="alert alert-success" id="mensagemSucesso"><?= htmlspecialchars($mensagemSucesso) ?></div>
  <?php endif; ?>
  <?php if ($mensagemErro): ?>
    <div class="alert alert-danger" id="mensagemErro"><?= htmlspecialchars($mensagemErro) ?></div>
  <?php endif; ?>

  <!-- Formulário para inserir/editar aqui ... (igual o que você já tem) -->


  <form method="POST" class="row g-3 mb-4">
    <input type="hidden" name="id" value="<?= htmlspecialchars($atividadeEdit['id'] ?? '') ?>">

    <div class="col-md-4">
      <label class="form-label">Data</label>
      <input type="date" name="data" class="form-control" required
        value="<?= htmlspecialchars($atividadeEdit['data'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Indicações Recebidas</label>
      <input type="number" name="indicacoes_recebidas" class="form-control" required
        value="<?= htmlspecialchars($atividadeEdit['indicacoes_recebidas'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Indicações Feitas</label>
      <input type="number" name="indicacoes_feitas" class="form-control" required
        value="<?= htmlspecialchars($atividadeEdit['indicacoes_feitas'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Conexões Realizadas</label>
      <input type="number" name="conexoes_realizadas" class="form-control" required
        value="<?= htmlspecialchars($atividadeEdit['conexoes_realizadas'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Negócios Fechados</label>
      <input type="number" name="negocios_fechados" class="form-control" required
        value="<?= htmlspecialchars($atividadeEdit['negocios_fechados'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Valor em Negócios Fechados (R$)</label>
      <input type="text" name="valor_negocios_fechados" class="form-control" placeholder="Ex: 1500.00" required
        value="<?= htmlspecialchars($atividadeEdit['valor_negocios_fechados'] ?? '') ?>">
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-rede"><?= $editar_id ? "Atualizar Atividade" : "Salvar Atividade" ?></button>
      <?php if ($editar_id): ?>
        <a href="membros_dashboard.php?pagina=indicacoes" class="btn btn-secondary">Cancelar Edição</a>
      <?php endif; ?>
    </div>
  </form>

  <hr>

  <h5>Indicações | Atividades do mês <?= htmlspecialchars($mesSelecionado) ?>/<?= $anoAtual ?></h5>
  

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Data</th>
        <th>Recebidas</th>
        <th>Feitas</th>
        <th>Realizadas</th>
        <th>Fechados</th>
        <th>Valor (R$)</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$atividades): ?>
        <tr><td colspan="7" class="text-center">Nenhuma atividade registrada neste mês.</td></tr>
      <?php else: ?>
        <?php foreach ($atividades as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['data']) ?></td>
            <td><?= htmlspecialchars($a['indicacoes_recebidas']) ?></td>
            <td><?= htmlspecialchars($a['indicacoes_feitas']) ?></td>
            <td><?= htmlspecialchars($a['conexoes_realizadas']) ?></td>
            <td><?= htmlspecialchars($a['negocios_fechados']) ?></td>
            <td><?= number_format($a['valor_negocios_fechados'], 2, ',', '.') ?></td>
            <td>
              <a href="membros_dashboard.php?pagina=indicacoes&editar=<?= $a['id'] ?>" class="btn btn-sm btn-editar">Editar</a>

              <!-- Botão Deletar com confirmação -->
              <a href="membros_dashboard.php?pagina=indicacoes&deletar=<?= $a['id'] ?>" 
                 onclick="return confirm('Tem certeza que deseja deletar esta atividade?');" 
                 class="btn btn-sm btn-deletar">Deletar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
        

  <!-- PAGINAÇÃO -->
  <?php if ($total_paginas > 1): ?>
<nav>
  <ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
      <li class="page-item <?= $i === $pagina_atual ? 'active' : '' ?>">
        <a class="page-link" href="membros_dashboard.php?pagina=indicacoes&mes=<?= $mesSelecionado ?>&p=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>



  <div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js"></script>

<script>
window.addEventListener('DOMContentLoaded', function () {
    const msgSuccess = document.getElementById('mensagemSucesso');
    if (msgSuccess) {
        setTimeout(() => {
            msgSuccess.style.display = 'none';
        }, 3000);
    }
    const msgError = document.getElementById('mensagemErro');
    if (msgError) {
        setTimeout(() => {
            msgError.style.display = 'none';
        }, 5000);
    }
});
</script>

</body>
</html>
