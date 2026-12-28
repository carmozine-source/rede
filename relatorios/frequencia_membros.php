<?php
require_once(__DIR__ . '/../conexao.php');

// Processar o formulário ao enviar
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['grupo_id'])) {
    $grupo_id = $_POST['grupo_id'];
    $data_reuniao = $_POST['data_reuniao'];
    $frequencias = $_POST['frequencia'];

    foreach ($frequencias as $membro_id => $status) {
        $stmt = $pdo->prepare("INSERT INTO frequencia (membro_id, grupo_id, data_reuniao, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$membro_id, $grupo_id, $data_reuniao, $status]);
    }

    $mensagem_sucesso = "<div class='alert alert-success mt-3'>Frequência registrada com sucesso!</div>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Frequência dos Membros</title>
   <link rel="stylesheet" href="../assets/css/style.css" />
   <link rel="shortcut icon" href="../assets/img/favicon.ico" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


 
</head>
<body>

<div class="container mt-5 mb-5">
  <h4 class="mb-4 titulo"><strong>Frequência dos Membros</strong></h4>

 <div id="accordion">
  <?php if (!empty($mensagem_sucesso)): ?>
    <div class="alert alert-success mt-3" id="mensagemSucesso"><?= $mensagem_sucesso ?></div>

    <script>
        // Função para esconder a mensagem após 3 segundos
        setTimeout(function() {
            var mensagem = document.getElementById("mensagemSucesso");
            if (mensagem) {
                mensagem.style.display = 'none';  // Esconde a mensagem
            }
        }, 3000); // 3000 milissegundos = 3 segundos
    </script>
<?php endif; ?>


    <div id="accordionGrupos">
      <?php
      $grupos = $pdo->query("SELECT * FROM grupos");
      while ($grupo = $grupos->fetch(PDO::FETCH_ASSOC)):
          $grupo_id = $grupo['id'];
          $grupo_nome = htmlspecialchars($grupo['nome']);

          $stmt = $pdo->prepare("SELECT * FROM membros WHERE grupo_id = ? AND status = 1");
          $stmt->execute([$grupo_id]);
          $membros_array = $stmt->fetchAll(PDO::FETCH_ASSOC);
      ?>

      <form method="post">
        <input type="hidden" name="grupo_id" value="<?= $grupo_id ?>">

        <div class="accordion-item mb-3">
          <h2 class="accordion-header" id="heading<?= $grupo_id ?>">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $grupo_id ?>" aria-expanded="false" aria-controls="collapse<?= $grupo_id ?>">
              <?= $grupo_nome ?>
            </button>
          </h2>
          <div id="collapse<?= $grupo_id ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $grupo_id ?>" data-bs-parent="#accordionGrupos">
            <div class="accordion-body">
              <div class="mb-3">
                <label for="data_reuniao_<?= $grupo_id ?>" class="form-label mt-3">Data da Reunião</label>
                <input type="date" class="form-control" name="data_reuniao" id="data_reuniao_<?= $grupo_id ?>" required>
              </div>

              <!-- Tabela de Frequência -->
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>Nome do Membro</th>
                    <th>Presente</th>
                    <th>Ausente</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (count($membros_array) === 0): ?>
                    <tr>
                      <td colspan="3">Nenhum membro ativo neste grupo.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($membros_array as $membro): ?>
                      <tr>
                        <td><?= htmlspecialchars($membro['proprietario']) ?></td>
                        <td class="text-center">
                          <input type="radio" class="btn-check" name="frequencia[<?= $membro['id'] ?>]" id="presente_<?= $grupo_id ?>_<?= $membro['id'] ?>" value="presente" required>
                          <label class="btn btn-outline-success btn-sm" for="presente_<?= $grupo_id ?>_<?= $membro['id'] ?>">Presente</label>
                        </td>
                        <td class="text-center">
                          <input type="radio" class="btn-check" name="frequencia[<?= $membro['id'] ?>]" id="ausente_<?= $grupo_id ?>_<?= $membro['id'] ?>" value="ausente" required>
                          <label class="btn btn-outline-danger btn-sm" for="ausente_<?= $grupo_id ?>_<?= $membro['id'] ?>">Ausente</label>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>

              <button type="submit" class="btn btn-primary mb-3 mt-3">Salvar Frequência</button>
            </div>
          </div>
        </div>
      </form>

      <?php endwhile; ?>
 </div>

</div>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

</body>
</html>
