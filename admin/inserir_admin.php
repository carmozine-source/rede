<?php
require_once '../conexao.php';

try {
    
   // $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <title>Inserir Administrador</title>

</head>
<body>
<div class="container mt-5">
    <h4 class="fw-bold titulo">Cadastro de Administrador</h4>

    <!-- Aqui a mensagem vai aparecer -->
    <div id="message"></div>

    <form id="editForm" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" required />
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required />
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" required />
        </div>

        <div class="mb-3">
            <label for="user" class="form-label">Usuário</label>
            <input type="text" class="form-control" id="user" name="user" required />
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto de Perfil</label>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" />
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar Administrador</button>
    </form>
</div>

<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Captura o form
const form = document.getElementById('editForm');
const messageDiv = document.getElementById('message');

form.addEventListener('submit', function(event) {
    event.preventDefault(); // evita o submit tradicional

    const formData = new FormData(form);

    fetch('salvar_admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Exibe mensagem
        if(data.status === 'success') {
            messageDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            form.reset(); // limpa o form
        } else {
            messageDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }

        // Esconde a mensagem após 3 segundos
        setTimeout(() => {
            messageDiv.innerHTML = '';
        }, 3000);
    })
    .catch(error => {
        messageDiv.innerHTML = `<div class="alert alert-danger">Erro na requisição. Tente novamente.</div>`;
        setTimeout(() => {
            messageDiv.innerHTML = '';
        }, 3000);
    });
});
</script>
</body>
</html>
