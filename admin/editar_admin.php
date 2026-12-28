<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../conexao.php';

// Obtém todos os administradores do banco de dados, sem os campos 'ultimo_login' e 'role'
$stmt = $pdo->query("SELECT id, nome, email, senha, user, status, criado_em, atualizado_em, recuperacao_token, foto FROM admins");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Administradores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="shortcut icon" href="../assets/img/favicon.ico" />

</head>
<body>

<div class="container mt-5">
    <h4 class="mb-4 titulo"><strong>Editar Administradores</strong></h4>

    <!-- Exibe a mensagem de sucesso ou erro -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert <?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php 
        // Limpa a mensagem após exibição
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        ?>
    <?php endif; ?>

    <table class="table table-bordered mt-5">
        <thead class="table-light">
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Usuário</th>
                <th>Status</th>
                <th>Criado Em</th>
                <th>Atualizado Em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?php echo htmlspecialchars($admin['nome']); ?></td>
                    <td><?php echo htmlspecialchars($admin['email']); ?></td>
                    <td><?php echo htmlspecialchars($admin['user']); ?></td>
                    <td class="text-center">
                        <span class="badge bg-<?php echo $admin['status'] ? 'success' : 'danger'; ?>">
                            <?php echo $admin['status'] ? 'Ativo' : 'Inativo'; ?>
                        </span>
                    </td>
                    <td class="text-center"><?php echo $admin['criado_em']; ?></td>
                    <td class="text-center"><?php echo $admin['atualizado_em']; ?></td>
                    <td class="text-center">
                        <button class="btn btn-editar" onclick="editarAdmin(<?php echo $admin['id']; ?>)"><i class="fa-solid fa-pen"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal para edição -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Administrador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST" action="salvar_admin.php" enctype="multipart/form-data">


                    <input type="hidden" id="edit_id" name="id">
                    
                    <div class="mb-3">
                        <label for="edit_nome" class="form-label">Nome:</label>
                        <input type="text" class="form-control" id="edit_nome" name="nome" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email:</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_user" class="form-label">Usuário:</label>
                        <input type="text" class="form-control" id="edit_user" name="user" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status:</label>
                        <select class="form-select" id="edit_status" name="status">
                            <option value="1">Ativo</option>
                            <option value="0">Inativo</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_foto" class="form-label">Foto:</label>
                        <input type="file" class="form-control" id="edit_foto" name="foto">
                    </div>

                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

<script>
function editarAdmin(id) {
    fetch('obter_admin.php?id=' + id)
        .then(response => {
            if (!response.ok) {
                throw new Error('Erro na requisição');
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                alert('Erro: ' + data.error);
                return;
            }

            // Preencher os campos do modal com os dados do administrador
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nome').value = data.nome;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_user').value = data.user;
            document.getElementById('edit_status').value = data.status;

            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        })
        .catch(error => console.error('Erro ao buscar dados:', error));
}

document.getElementById('editForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Previne o envio tradicional

    const formData = new FormData(this);

    fetch('salvar_admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erro ao salvar administrador.');
        }
        return response.json();
    })
    .then(data => {
        exibirMensagem(data.status === 'success' ? 'alert-success' : 'alert-danger', data.message);

        const editModalElement = document.getElementById('editModal');
        const editModal = bootstrap.Modal.getInstance(editModalElement);
        editModal.hide();

        // Recarrega a página para atualizar os dados automaticamente
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    })
    .catch(error => console.error('Erro ao salvar administrador:', error));
});

// Função para exibir mensagens de sucesso ou erro
function exibirMensagem(tipo, mensagem) {
    const messageDiv = document.createElement('div');
    messageDiv.classList.add('alert', tipo, 'alert-dismissible', 'fade', 'show');
    messageDiv.innerHTML = `
        ${mensagem}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    `;

    const container = document.querySelector('.container');
    container.insertBefore(messageDiv, container.children[1]);

    setTimeout(() => {
        messageDiv.remove();
    }, 3000);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
