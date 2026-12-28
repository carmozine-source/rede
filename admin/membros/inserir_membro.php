<?php

require_once '../conexao.php';

// Busca os grupos para o select
$grupos = $pdo->query("SELECT id, nome FROM grupos")->fetchAll(PDO::FETCH_ASSOC);

// Processamento do formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $grupo_id = $_POST['grupo_id'];
    $cnpj = $_POST['cnpj'];
    $razao_social = $_POST['razao_social'];
    $proprietario = $_POST['proprietario'];
    $data_nascimento_proprietario = $_POST['data_nascimento_proprietario'];
    $telefone_proprietario = $_POST['telefone_proprietario'];
    $representante_legal = $_POST['representante_legal'];
    $telefone_representante_legal = $_POST['telefone_representante_legal'];
    $data_nascimento_representante = $_POST['data_nascimento_representante'];
    $data_criacao = date('Y-m-d H:i:s');

    // Verifica se o e-mail já existe
    $verifica = $pdo->prepare("SELECT COUNT(*) FROM membros WHERE email = :email");
    $verifica->bindParam(':email', $email);
    $verifica->execute();
    $existe = $verifica->fetchColumn();

    // Exibe mensagens dentro do container
    echo "<div class='container mt-4'>";  // Início do container

    if ($existe > 0) {
        echo "<div class='alert alert-warning' id='msgErro'>Este e-mail já está cadastrado.</div>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO membros (
            email, senha, grupo_id, cnpj, razao_social, proprietario, data_nascimento_proprietario,
            telefone_proprietario, representante_legal, telefone_representante_legal,
            data_nascimento_representante, data_criacao
        ) VALUES (
            :email, :senha, :grupo_id, :cnpj, :razao_social, :proprietario, :data_nascimento_proprietario,
            :telefone_proprietario, :representante_legal, :telefone_representante_legal,
            :data_nascimento_representante, :data_criacao
        )");

        $stmt->execute([
            ':email' => $email,
            ':senha' => $senha,
            ':grupo_id' => $grupo_id,
            ':cnpj' => $cnpj,
            ':razao_social' => $razao_social,
            ':proprietario' => $proprietario,
            ':data_nascimento_proprietario' => $data_nascimento_proprietario,
            ':telefone_proprietario' => $telefone_proprietario,
            ':representante_legal' => $representante_legal,
            ':telefone_representante_legal' => $telefone_representante_legal,
            ':data_nascimento_representante' => $data_nascimento_representante,
            ':data_criacao' => $data_criacao
        ]);

        echo "<div class='alert alert-success' id='msgSucesso'>Membro cadastrado com sucesso!</div>";
    }

    echo "</div>";  // Fim do container
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REDE DE NEGÓCIOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../assets/img/favicon.ico" />
    <link rel="stylesheet" href="../assets/css/style.css" />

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
    <h4 class="titulo"><strong>Inserir Membros</strong></h4>

    <div id="message"><?php if (isset($mensagem)) { echo "<div class='alert alert-success'>$mensagem</div>"; } ?> </div>
    
    <form method="POST">
        
<div class="row mt-3">
    <div class="col-sm-6">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="col-sm-6">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" name="senha" class="form-control" required>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-6">
        <label for="grupo_id" class="form-label">Grupo</label>
        <select name="grupo_id" class="form-control" required>
            <option value="">Selecione um grupo</option>
            <?php foreach ($grupos as $grupo) {
                echo "<option value='{$grupo['id']}'>{$grupo['nome']}</option>";
            } ?>
        </select>
    </div>
    <div class="col-sm-6">
        <label for="cnpj" class="form-label">CNPJ</label>
        <input type="text" name="cnpj" class="form-control" required>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12">
        <label for="razao_social" class="form-label">Razão Social</label>
        <input type="text" name="razao_social" class="form-control" required>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12">
        <label for="proprietario" class="form-label">Proprietário</label>
            <input type="text" name="proprietario" class="form-control" required>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-6">
        <label for="data_nascimento_proprietario" class="form-label">Data de Nascimento do Proprietário</label>
        <input type="date" name="data_nascimento_proprietario" class="form-control" required>
    </div>
    <div class="col-sm-6">
        <label for="telefone_proprietario" class="form-label">Telefone do Proprietário</label>
        <input type="text" name="telefone_proprietario" class="form-control" required>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12">
        <label for="representante_legal" class="form-label">Representante Legal</label>
        <input type="text" name="representante_legal" class="form-control">
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-6">
    <label for="data_nascimento_representante" class="form-label">Data de Nascimento do Representante</label>
    <input type="date" name="data_nascimento_representante" class="form-control">
        
    </div>
    <div class="col-sm-6">
    <label for="telefone_representante_legal" class="form-label">Telefone do Representante Legal</label>
    <input type="text" name="telefone_representante_legal" class="form-control">
    </div>
</div>



<div class="row mt-3">
    <div class="col">
        <button type="submit" class="btn btn-primary">Inserir</button>
    </div>
    
</div>


    </form>
</div>


<div class="container mt-5 mb-5">Desenvolvido por <a href="https://www.acifranca.com.br/agenciaacif/" target="_blank" class="agencia">AGÊNCIA ACIF</a></div>


<script>
// Função para esconder a mensagem após 3 segundos
window.onload = function() {
    const messageDiv = document.getElementById('message');
    if (messageDiv.innerHTML.trim() !== '') {
        setTimeout(function() {
            messageDiv.innerHTML = ''; // Limpa a mensagem após 3 segundos
        }, 3000);
    }
};
</script>

<script>
    // Função para esconder a mensagem após 3 segundos
    setTimeout(function() {
        var erroMsg = document.getElementById('msgErro');
        var sucessoMsg = document.getElementById('msgSucesso');
        
        if (erroMsg) {
            erroMsg.style.display = 'none';
        }

        if (sucessoMsg) {
            sucessoMsg.style.display = 'none';
        }
    }, 3000); // 3000 milissegundos = 3 segundos
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
