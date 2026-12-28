<?php
// Conexão com o banco de dados
require_once __DIR__ . '/../../conexao.php';

// Consulta para obter todos os grupos
$stmtGrupos = $pdo->query("SELECT id, nome FROM grupos");
$grupos = $stmtGrupos->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Membros por Grupo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="shortcut icon" href="../assets/img/favicon.ico" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Função para carregar o conteúdo do modal de edição
        function carregarEdicaoMembro(id) {
            $.ajax({
                url: "membros/editar_membro.php",  // A URL da página que contém o formulário de edição
                type: "GET",
                data: { id: id },
                success: function(response) {
                    $("#modalContent").html(response);  // Carregar o formulário dentro do modal
                    $("#editModal").modal('show');  // Exibir o modal
                },
                error: function() {
                    alert("Erro ao carregar a edição do membro.");
                }
            });
        }
    </script>

</head>
<body>

<div class="container mt-5 mb-5">
    <h4 class="mb-4 titulo"><strong>Lista de Membros por Grupo</strong></h4>

    <div id="accordion">
        <?php foreach ($grupos as $grupo): ?>
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading<?php echo $grupo['id']; ?>">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $grupo['id']; ?>" aria-expanded="true" aria-controls="collapse<?php echo $grupo['id']; ?>">
                        <?php echo htmlspecialchars($grupo['nome']); ?>
                    </button>
                </h2>
                <div id="collapse<?php echo $grupo['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $grupo['id']; ?>" data-bs-parent="#accordion">
                    <div class="accordion-body">
                        <?php
                        // Consulta para obter membros de cada grupo
                        $stmtMembros = $pdo->prepare("SELECT id, email, cnpj, razao_social, proprietario, representante_legal, status FROM membros WHERE grupo_id = ?");
                        $stmtMembros->execute([$grupo['id']]);
                        $membros = $stmtMembros->fetchAll(PDO::FETCH_ASSOC);
                        ?>

                        <table class="table table-bordered">
                            <thead class="table-light">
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
                            <?php if (count($membros) > 0): ?>
                                <?php foreach ($membros as $membro): ?>
                                    <tr id="membro<?php echo $membro['id']; ?>">
                                        <td><?php echo htmlspecialchars($membro['email']); ?></td>
                                        <td><?php echo htmlspecialchars($membro['razao_social']); ?></td>
                                        <td><?php echo htmlspecialchars($membro['proprietario']); ?></td>
                                        <td><?php echo htmlspecialchars($membro['representante_legal']); ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-<?php echo $membro['status'] ? 'success' : 'danger'; ?>">
                                                <?php echo $membro['status'] ? 'Ativo' : 'Inativo'; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <!-- Botão para abrir o modal de edição -->
                                            <button class="btn btn-editar btn-sm" onclick="carregarEdicaoMembro(<?php echo $membro['id']; ?>)"><i class="fa-solid fa-pen"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">Nenhum membro encontrado para este grupo.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

<!-- Modal de Edição -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel"><strong>Editar Membro</strong></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalContent">
        <!-- O conteúdo do formulário de edição será carregado aqui via AJAX -->
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
