<?php
// Conexão com o banco de dados (ajuste conforme necessário)
require_once __DIR__ . '/../../conexao.php';

// Verifica se o parâmetro 'id' foi passado na URL e é numérico
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Consulta para obter os dados do membro
    $stmt = $pdo->prepare("SELECT * FROM membros WHERE id = :id LIMIT 1");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $membro = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$membro) {
        echo "Membro não encontrado.";
        exit;
    }
} else {
    echo "ID inválido.";
    exit;
}

// Consulta para obter todos os grupos (para o select)
$stmtGrupos = $pdo->query("SELECT id, nome FROM grupos");
$grupos = $stmtGrupos->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Membro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>

body{
    background-color: #ebebeb;
}

.btn-primary{
    background-color: #FFC200;
    color:rgb(56, 54, 54);
    border-radius: 0px;
    color: #ffffff;
    border: 0px;
}

.btn-primary:hover{
    background-color:rgb(255, 187, 0);
    color:rgb(56, 54, 54);
    border-radius: 0px;
    color: white;
    border: 0px;
}

.btn-success{
    background-color: #008000;
    color:#fff;
    border-radius: 0px;
    color: #ffffff;
    border: 0px;
}

.btn-success:hover{
    background-color:rgb(2, 92, 2);
    color:#fff;
    border-radius: 0px;
    color: white;
    border: 0px;
}


</style>


</head>
<body>
<div class="container mt-5">
    
<form method="POST" action="membros/salvar_membro.php">

    <input type="hidden" name="id" value="<?php echo htmlspecialchars($membro['id']); ?>">

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="edit_email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="edit_email" name="email" value="<?php echo htmlspecialchars($membro['email']); ?>" required>
        </div>
        <div class="col-md-6">
            <label for="edit_senha" class="form-label">Senha:</label>
            <input type="password" class="form-control" id="edit_senha" name="senha" value="<?php echo htmlspecialchars($membro['senha']); ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="edit_grupo" class="form-label">Grupo:</label>
            <select class="form-select" id="edit_grupo" name="grupo_id" required>
                <?php foreach ($grupos as $grupo): ?>
                    <option value="<?php echo $grupo['id']; ?>" <?php if($membro['grupo_id'] == $grupo['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($grupo['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="edit_cnpj" class="form-label">CNPJ:</label>
            <input type="text" class="form-control" id="edit_cnpj" name="cnpj" value="<?php echo htmlspecialchars($membro['cnpj']); ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="edit_razao_social" class="form-label">Razão Social:</label>
            <input type="text" class="form-control" id="edit_razao_social" name="razao_social" value="<?php echo htmlspecialchars($membro['razao_social']); ?>" required>
        </div>
        <div class="col-md-6">
            <label for="edit_proprietario" class="form-label">Proprietário:</label>
            <input type="text" class="form-control" id="edit_proprietario" name="proprietario" value="<?php echo htmlspecialchars($membro['proprietario']); ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="edit_data_nascimento_proprietario" class="form-label">Data de Nascimento do Proprietário:</label>
            <input type="date" class="form-control" id="edit_data_nascimento_proprietario" name="data_nascimento_proprietario" value="<?php echo htmlspecialchars($membro['data_nascimento_proprietario']); ?>" required>
        </div>
        <div class="col-md-6">
            <label for="edit_telefone_proprietario" class="form-label">Telefone do Proprietário:</label>
            <input type="text" class="form-control" id="edit_telefone_proprietario" name="telefone_proprietario" value="<?php echo htmlspecialchars($membro['telefone_proprietario']); ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="edit_representante_legal" class="form-label">Representante Legal:</label>
            <input type="text" class="form-control" id="edit_representante_legal" name="representante_legal" value="<?php echo htmlspecialchars($membro['representante_legal']); ?>" required>
        </div>
        <div class="col-md-6">
            <label for="edit_telefone_representante_legal" class="form-label">Telefone do Representante Legal:</label>
            <input type="text" class="form-control" id="edit_telefone_representante_legal" name="telefone_representante_legal" value="<?php echo htmlspecialchars($membro['telefone_representante_legal']); ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="edit_data_nascimento_representante" class="form-label">Data de Nascimento do Representante:</label>
            <input type="date" class="form-control" id="edit_data_nascimento_representante" name="data_nascimento_representante" value="<?php echo htmlspecialchars($membro['data_nascimento_representante']); ?>" required>
        </div>
        <div class="col-md-6">
            <label for="edit_status" class="form-label">Status:</label>
            <select class="form-select" id="edit_status" name="status">
                <option value="1" <?php if ($membro['status'] == 1) echo 'selected'; ?>>Ativo</option>
                <option value="0" <?php if ($membro['status'] == 0) echo 'selected'; ?>>Inativo</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">CANCELAR</button>
</form>

</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
