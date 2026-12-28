<?php
require_once '../conexao.php';

// Verificar ou criar a tabela 'grupos'
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS grupos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;
    ");
} catch (PDOException $e) {
    die("Erro ao verificar ou criar a tabela 'grupos': " . $e->getMessage());
}

// Variável para mensagens
$mensagem = "";
$mensagem_cor = "alert-info"; // Cor padrão para mensagens

// Inserir um novo grupo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome_grupo'])) {
    $nome_grupo = trim($_POST['nome_grupo']);
    if (!empty($nome_grupo)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO grupos (nome) VALUES (:nome)");
            $stmt->bindParam(':nome', $nome_grupo);
            $stmt->execute();
            $mensagem = "Grupo criado com sucesso!";
            $mensagem_cor = "alert-success";  // Cor verde para sucesso
        } catch (PDOException $e) {
            $mensagem = "Erro ao criar o grupo: " . $e->getMessage();
            $mensagem_cor = "alert-danger";  // Cor vermelha para erro
        }
    } else {
        $mensagem = "O nome do grupo não pode estar vazio.";
        $mensagem_cor = "alert-info";  // Cor azul para aviso
    }
}

// Editar grupo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_grupo'], $_POST['nome_grupo_editar'])) {
    $id_grupo = (int)$_POST['id_grupo'];
    $nome_grupo_editar = trim($_POST['nome_grupo_editar']);
    
    if (!empty($nome_grupo_editar)) {
        try {
            $stmt = $pdo->prepare("UPDATE grupos SET nome = :nome WHERE id = :id");
            $stmt->bindParam(':nome', $nome_grupo_editar);
            $stmt->bindParam(':id', $id_grupo);
            $stmt->execute();
            $mensagem = "Grupo atualizado com sucesso!";
            $mensagem_cor = "alert-success";  // Cor verde para sucesso
        } catch (PDOException $e) {
            $mensagem = "Erro ao atualizar o grupo: " . $e->getMessage();
            $mensagem_cor = "alert-danger";  // Cor vermelha para erro
        }
    } else {
        $mensagem = "O nome do grupo não pode estar vazio.";
        $mensagem_cor = "alert-info";  // Cor azul para aviso
    }
}

// Deletar grupo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_grupo_deletar'])) {
    $id_grupo_deletar = (int)$_POST['id_grupo_deletar'];
    try {
        $stmt = $pdo->prepare("DELETE FROM grupos WHERE id = :id");
        $stmt->bindParam(':id', $id_grupo_deletar);
        $stmt->execute();
        $mensagem = "Grupo excluído com sucesso!";
        $mensagem_cor = "alert-success";  // Cor verde para sucesso
    } catch (PDOException $e) {
        $mensagem = "Erro ao excluir o grupo: " . $e->getMessage();
        $mensagem_cor = "alert-danger";  // Cor vermelha para erro
    }
}

// Listar todos os grupos existentes
$grupos = [];
try {
    $stmt = $pdo->query("
        SELECT g.id, g.nome, g.data_criacao,
               (SELECT COUNT(*) FROM membros WHERE grupo_id = g.id) AS total_membros
        FROM grupos g
    ");
    $grupos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem = "Erro ao listar os grupos: " . $e->getMessage();
    $mensagem_cor = "alert-danger";  // Cor vermelha para erro
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Grupos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="shortcut icon" href="../assets/img/favicon.ico" />

    <style>

.titulo{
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
    <h4 class="mb-4 titulo"><strong>Gerenciar Grupos</strong></h4>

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

    <!-- Formulário para adicionar grupo -->
    <form method="POST" action="">
        <div class="mb-3">
            <label for="nome_grupo" class="form-label">Digitar nome do grupo:</label>
            <input type="text" id="nome_grupo" name="nome_grupo" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Criar Grupo</button>
    </form>

    <hr>

    <!-- Tabela de grupos -->
    <h2 class="mb-3">Grupos Existentes</h2>
    <?php if (count($grupos) > 0) : ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <!--<th>ID</th>-->
                    <th>Nome</th>
                    <th>Data de Criação</th>
                    <th>Total de Membros</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grupos as $grupo) : ?>
                    <tr>
                        <!--<td><?= htmlspecialchars($grupo['id']) ?></td>-->
                        <td><?= htmlspecialchars($grupo['nome']) ?></td>
                        <td><?= htmlspecialchars($grupo['data_criacao']) ?></td>
                        <td><?= htmlspecialchars($grupo['total_membros']) ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="abrirModalEditar(<?= $grupo['id'] ?>, '<?= htmlspecialchars($grupo['nome']) ?>')">Editar</button>
                            <button class="btn btn-danger btn-sm" onclick="abrirModalDeletar(<?= $grupo['id'] ?>)">Deletar</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p>Não há grupos cadastrados.</p>
    <?php endif; ?>
</div>

<!-- Modais -->
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Grupo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_grupo" id="idGrupoEditar">
                <div class="mb-3">
                    <label for="nomeGrupoEditar" class="form-label">Nome</label>
                    <input type="text" name="nome_grupo_editar" id="nomeGrupoEditar" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalDeletar" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Deletar Grupo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir este grupo?</p>
                <input type="hidden" name="id_grupo_deletar" id="idGrupoDeletar">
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
    function abrirModalEditar(id, nome) {
        document.getElementById('idGrupoEditar').value = id;
        document.getElementById('nomeGrupoEditar').value = nome;
        var modal = new bootstrap.Modal(document.getElementById('modalEditar'));
        modal.show();
    }

    function abrirModalDeletar(id) {
        document.getElementById('idGrupoDeletar').value = id;
        var modal = new bootstrap.Modal(document.getElementById('modalDeletar'));
        modal.show();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
