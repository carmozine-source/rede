<?php
require_once '../conexao.php';

// Variáveis para mensagens
$mensagem = "";
$mensagem_cor = "alert-info"; // Cor padrão para mensagens

// Deletar membro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_membro_deletar'])) {
    $id_membro_deletar = (int)$_POST['id_membro_deletar'];
    try {
        // Primeiro, excluímos as visitas associadas ao membro
        $stmtVisitas = $pdo->prepare("DELETE FROM visitas_membro WHERE membro_id = :id");
        $stmtVisitas->bindParam(':id', $id_membro_deletar);
        $stmtVisitas->execute();
        
        // Agora, excluímos o membro
        $stmtMembro = $pdo->prepare("DELETE FROM membros WHERE id = :id");
        $stmtMembro->bindParam(':id', $id_membro_deletar);
        $stmtMembro->execute();

        $mensagem = "Membro e suas visitas excluídos com sucesso!";
        $mensagem_cor = "alert-success";  // Cor verde para sucesso
    } catch (PDOException $e) {
        $mensagem = "Erro ao excluir o membro: " . $e->getMessage();
        $mensagem_cor = "alert-danger";  // Cor vermelha para erro
    }
}

// Listar todos os membros existentes
$membros = [];
try {
    $stmt = $pdo->query("SELECT id, email, razao_social, proprietario, representante_legal, status FROM membros");
    $membros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem = "Erro ao listar os membros: " . $e->getMessage();
    $mensagem_cor = "alert-danger";  // Cor vermelha para erro
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Membros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="shortcut icon" href="../assets/img/favicon.ico" />
    <style>
        .titulo {
            background-color: #ffffff;
            padding: 15px;
            display: flex;
            justify-content: left;
            align-items: center;
            border-left: 10px solid #ffc107;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h4 class="mb-4 titulo"><strong>Gerenciar Membros</strong></h4>

    <?php if (!empty($mensagem)) : ?>
        <div class="alert <?= $mensagem_cor ?> alert-dismissible fade show" role="alert" id="mensagem">
            <?= htmlspecialchars($mensagem) ?>
        </div>
        <script>
            setTimeout(function() {
                document.getElementById('mensagem').style.display = 'none';
            }, 3000);  // Esconde a mensagem após 3 segundos
        </script>
    <?php endif; ?>

    <!-- Tabela de membros -->
    <?php if (count($membros) > 0) : ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Email</th>
                    <th>Razão Social</th>
                    <th>Proprietário</th>
                    <th>Representante Legal</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($membros as $membro) : ?>
                    <tr>
                        <td><?= htmlspecialchars($membro['email']) ?></td>
                        <td><?= htmlspecialchars($membro['razao_social']) ?></td>
                        <td><?= htmlspecialchars($membro['proprietario']) ?></td>
                        <td><?= htmlspecialchars($membro['representante_legal']) ?></td>
                        <td>
                            <span class="badge bg-<?= $membro['status'] ? 'success' : 'danger'; ?>">
                                <?= $membro['status'] ? 'Ativo' : 'Inativo'; ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="abrirModalDeletar(<?= $membro['id'] ?>)">Deletar</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p>Não há membros cadastrados.</p>
    <?php endif; ?>
</div>

<!-- Modal de Deletar Membro -->
<div class="modal fade" id="modalDeletar" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Deletar Membro</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir este membro?</p>
                <input type="hidden" name="id_membro_deletar" id="idMembroDeletar">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Excluir</button>
            </div>
        </form>
    </div>
</div>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank">AGÊNCIA ACIF</a></div>

<script>
    // Função para abrir o modal de exclusão com o ID do membro
    function abrirModalDeletar(id) {
        document.getElementById('idMembroDeletar').value = id;
        var modal = new bootstrap.Modal(document.getElementById('modalDeletar'));
        modal.show();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
