<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../conexao.php');

if (!isset($_SESSION['membro_id'])) {
    $_SESSION['membro_id'] = 1;
}
$membro_id = $_SESSION['membro_id'];

$mensagemSucesso = false;
$mensagemErro = false;

$editar_id = $_GET['editar'] ?? null;
$visitaEdit = null;

$deletar_id = $_GET['deletar'] ?? null;

if ($deletar_id) {
    $stmt = $pdo->prepare("DELETE FROM visitas_membro WHERE id = :id AND membro_id = :membro_id");
    $stmt->execute([':id' => $deletar_id, ':membro_id' => $membro_id]);

    if ($stmt->rowCount()) {
        header("Location: membros_dashboard.php?pagina=visitas");
        exit;
    } else {
        $mensagemErro = "Erro ao deletar ou visita não encontrada.";
    }
}

/* ==========================================================
   BUSCAR RAZÃO SOCIAL DO MEMBRO
========================================================== */
$stmtEmpresa = $pdo->prepare("SELECT razao_social FROM membros WHERE id = :membro_id");
$stmtEmpresa->execute([':membro_id' => $membro_id]);
$empresa_membro = $stmtEmpresa->fetchColumn() ?: 'Empresa não informada';

// Paginação
$registros_por_pagina = 10;
$pagina_atual = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$offset = ($pagina_atual - 1) * $registros_por_pagina;

// Contar total de registros
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM visitas_membro WHERE membro_id = :membro_id");
$totalStmt->execute([':membro_id' => $membro_id]);
$total_registros = $totalStmt->fetchColumn();
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Buscar visitas com LIMIT
$stmt = $pdo->prepare("SELECT * FROM visitas_membro WHERE membro_id = :membro_id ORDER BY data DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':membro_id', $membro_id, PDO::PARAM_INT);
$stmt->bindValue(':limit', $registros_por_pagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$visitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($editar_id) {
    $stmt = $pdo->prepare("SELECT * FROM visitas_membro WHERE id = :id AND membro_id = :membro_id");
    $stmt->execute([':id' => $editar_id, ':membro_id' => $membro_id]);
    $visitaEdit = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$visitaEdit) {
        $mensagemErro = "Visita não encontrada ou sem permissão para editar.";
        $editar_id = null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $data = $_POST['data'] ?? null;
    $empresa_visitada = $_POST['empresa_visitada'] ?? '';
    $faz_parte_rede = $_POST['faz_parte_rede'] ?? 'Não';
    $valor_negociado = floatval(str_replace(',', '.', $_POST['valor_negociado'] ?? 0));

    if ($id) {
        $stmt = $pdo->prepare("UPDATE visitas_membro SET
            empresa = :empresa,
            data = :data,
            empresa_visitada = :empresa_visitada,
            faz_parte_rede = :faz_parte_rede,
            valor_negociado = :valor_negociado
            WHERE id = :id AND membro_id = :membro_id
        ");
        $stmt->execute([
            ':empresa' => $empresa_membro,
            ':data' => $data,
            ':empresa_visitada' => $empresa_visitada,
            ':faz_parte_rede' => $faz_parte_rede,
            ':valor_negociado' => $valor_negociado,
            ':id' => $id,
            ':membro_id' => $membro_id
        ]);
        if ($stmt->rowCount()) {
            header("Location: membros_dashboard.php?pagina=visitas");
            exit;
        } else {
            $mensagemErro = "Nenhuma alteração feita ou erro na atualização.";
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO visitas_membro (
            membro_id, empresa, data, empresa_visitada, faz_parte_rede, valor_negociado
        ) VALUES (
            :membro_id, :empresa, :data, :empresa_visitada, :faz_parte_rede, :valor_negociado
        )");

        $stmt->execute([
            ':membro_id' => $membro_id,
            ':empresa' => $empresa_membro,
            ':data' => $data,
            ':empresa_visitada' => $empresa_visitada,
            ':faz_parte_rede' => $faz_parte_rede,
            ':valor_negociado' => $valor_negociado
        ]);

        if ($stmt->rowCount()) {
            header("Location: membros_dashboard.php?pagina=visitas");
            exit;
        }
    }
}
?>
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

.table-bordered th,
.table-bordered td {
  background-color: #fff; /* fundo branco */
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

<div class="container py-4">
    <h4 class="titulo"><strong>Registrar Negócios</strong></h4><br><br>

    <?php if ($mensagemSucesso): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensagemSucesso) ?></div>
    <?php endif; ?>
    <?php if ($mensagemErro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($mensagemErro) ?></div>
    <?php endif; ?>

    <form method="POST" action="membros_dashboard.php?pagina=visitas<?= $editar_id ? "&editar=" . $editar_id : '' ?>" class="row g-3 mb-4">
        <input type="hidden" name="id" value="<?= htmlspecialchars($visitaEdit['id'] ?? '') ?>">

        <div class="col-md-4">
            <label class="form-label">Data da Visita</label>
            <input type="date" name="data" class="form-control" required
                value="<?= htmlspecialchars($visitaEdit['data'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Empresa</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($empresa_membro) ?>" readonly>
        </div>
        <div class="col-md-4">
            <label class="form-label">Empresa Visitada</label>
            <input type="text" name="empresa_visitada" class="form-control" required
                value="<?= htmlspecialchars($visitaEdit['empresa_visitada'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Empresa faz parte da rede?</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="faz_parte_rede" value="Sim" required
                    <?= ($visitaEdit && $visitaEdit['faz_parte_rede'] === 'Sim') ? 'checked' : '' ?>>
                <label class="form-check-label">Sim</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="faz_parte_rede" value="Não"
                    <?= ($visitaEdit && $visitaEdit['faz_parte_rede'] === 'Não') ? 'checked' : '' ?>>
                <label class="form-check-label">Não</label>
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Valor Negociado (R$)</label>
            <input type="text" name="valor_negociado" class="form-control" placeholder="Ex: 500.00"
                value="<?= isset($visitaEdit['valor_negociado']) ? number_format($visitaEdit['valor_negociado'], 2, ',', '.') : '' ?>">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-rede"><?= $editar_id ? 'Atualizar Visita' : 'Salvar Visita' ?></button>
            <?php if ($editar_id): ?>
                <a href="membros_dashboard.php?pagina=visitas" class="btn btn-secondary">Cancelar Edição</a>
            <?php endif; ?>
        </div>
    </form>

    <hr>
    <h5>Visitas Registradas</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Data</th>
                <th>Empresa</th>
                <th>Empresa Visitada</th>
                <th>Faz parte da rede?</th>
                <th>Valor Negociado (R$)</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($visitas)): ?>
                <tr><td colspan="6" class="text-center">Nenhuma visita registrada.</td></tr>
            <?php else: ?>
                <?php foreach ($visitas as $v): ?>
                    <tr>
                        <td><?= htmlspecialchars($v['data']) ?></td>
                        <td><?= htmlspecialchars($v['empresa']) ?></td>
                        <td><?= htmlspecialchars($v['empresa_visitada']) ?></td>
                        <td><?= htmlspecialchars($v['faz_parte_rede']) ?></td>
                        <td><?= number_format($v['valor_negociado'], 2, ',', '.') ?></td>
                        <td>
                            <a href="membros_dashboard.php?pagina=visitas&editar=<?= $v['id'] ?>" class="btn btn-sm btn-editar">Editar</a>
                            <a href="membros_dashboard.php?pagina=visitas&deletar=<?= $v['id'] ?>"
                               class="btn btn-sm btn-deletar" onclick="return confirm('Tem certeza que deseja deletar esta visita?');">Deletar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Paginação -->
    <?php if ($total_paginas > 1): ?>
    <nav>
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <li class="page-item <?= $i === $pagina_atual ? 'active' : '' ?>">
                    <a class="page-link" href="membros_dashboard.php?pagina=visitas&p=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>

</div>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js"></script>
