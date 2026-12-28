<?php
// Conexão com o banco de dados
require_once(__DIR__ . '/../../conexao.php');

// Busca todos os grupos
$sqlGrupos = "SELECT * FROM grupos";
$stmtGrupos = $pdo->query($sqlGrupos);
$grupos = $stmtGrupos->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Grupos e Membros</title>
    <!-- Adicionando o link para o Bootstrap -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div class="container mt-4">
        <h1 class="mb-4">Lista de Grupos</h1>

        <div class="list-group">
            <?php foreach ($grupos as $grupo): ?>
                <div class="grupo list-group-item">
                    <h3 class="grupo-nome" data-id="<?php echo $grupo['id']; ?>" style="cursor: pointer;"><?php echo htmlspecialchars($grupo['nome']); ?></h3>
                    <div class="membros" id="membros_<?php echo $grupo['id']; ?>" style="display: none; margin-top: 10px;">
                        <!-- Os membros vão aparecer aqui -->
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank">AGÊNCIA ACIF</a></div>

    <script>
        // Quando o nome do grupo for clicado, ele mostra os membros
        $('.grupo-nome').click(function() {
            var grupoId = $(this).data('id');
            var membrosDiv = $('#membros_' + grupoId);
            
            // Se a lista de membros estiver oculta, mostramos
            if (membrosDiv.is(':hidden')) {
                membrosDiv.show();
                // Enviamos uma requisição para buscar os membros desse grupo
                $.ajax({
                    type: 'GET',
                    url: 'listar_membros.php',
                    data: { grupo_id: grupoId },
                    success: function(response) {
                        membrosDiv.html(response);
                    },
                    error: function() {
                        alert('Erro ao carregar membros.');
                    }
                });
            } else {
                membrosDiv.hide(); // Se já estiver visível, ocultamos
            }
        });

        // Função para deletar o membro
        function deletarMembro(membroId) {
            if (confirm('Tem certeza de que deseja deletar este membro?')) {
                $.ajax({
                    type: 'POST',
                    url: 'deletar_membro.php',
                    data: { id: membroId },
                    success: function(response) {
                        alert('Membro deletado com sucesso!');
                        // Recarrega os membros para mostrar a atualização
                        var grupoId = $('#membros_' + response).data('grupo');
                        $('#membros_' + grupoId).load('listar_membros.php?grupo_id=' + grupoId);
                    },
                    error: function() {
                        alert('Erro ao deletar o membro.');
                    }
                });
            }
        }
    </script>

    <!-- Adicionando o script do Bootstrap -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
