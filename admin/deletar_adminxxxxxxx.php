<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../conexao.php';

// Obtém todos os administradores do banco de dados
$stmt = $pdo->query("SELECT id, nome, email, user, status, criado_em FROM admins");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Administradores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <h4 class="mb-4 titulo"><strong>Deletar Administradores</strong></h4>

    <div id="message"></div> <!-- Aqui a mensagem de sucesso ou erro será exibida -->

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <!--<th>ID</th>-->
                <th>Nome</th>
                <th>Email</th>
                <th>Usuário</th>
                <th>Status</th>
                <th>Criado Em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admins as $admin): ?>
                <tr>
                    <!--<td><?php echo $admin['id']; ?></td>-->
                    <td><?php echo htmlspecialchars($admin['nome']); ?></td>
                    <td><?php echo htmlspecialchars($admin['email']); ?></td>
                    <td><?php echo htmlspecialchars($admin['user']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $admin['status'] ? 'success' : 'danger'; ?>">
                            <?php echo $admin['status'] ? 'Ativo' : 'Inativo'; ?>
                        </span>
                    </td>
                    <td><?php echo $admin['criado_em']; ?></td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deletarAdmin(<?php echo $admin['id']; ?>)">
                            Deletar
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal de confirmação para deletar -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Exclusão</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza de que deseja excluir este administrador?</p>
                <form id="deleteForm" method="POST" action="excluir_admin.php">
                    <input type="hidden" id="delete_id" name="id">
                    <button type="submit" class="btn btn-danger">Deletar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deletarAdmin(id) {
    document.getElementById('delete_id').value = id;
    
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

document.getElementById('deleteForm').addEventListener('submit', function(event) {
    event.preventDefault();

    var id = document.getElementById('delete_id').value;
    
    // Enviar a requisição AJAX para excluir o administrador
    fetch('excluir_admin.php', {
        method: 'POST',
        body: new URLSearchParams('id=' + id)
    })
    .then(response => response.json())
    .then(data => {
        // Mostrar a mensagem de sucesso ou erro no conteúdo
        const messageDiv = document.getElementById('message');
        
        if (data.success) {
            messageDiv.innerHTML = '<div class="alert alert-success">Administrador deletado com sucesso!</div>';
        } else {
            messageDiv.innerHTML = '<div class="alert alert-danger">Erro ao deletar administrador.</div>';
        }
        
        // Atualizar a lista de administradores
        setTimeout(function() {
            location.reload(); // Recarregar a página para refletir as alterações
        }, 2000);
        
        // Fechar o modal
        var deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
        deleteModal.hide();
    })
    .catch(error => console.error('Erro:', error));
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
