<?php
// Conexão com o banco de dados
require_once(__DIR__ . '/../../conexao.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $senha = !empty($_POST['senha']) ? password_hash($_POST['senha'], PASSWORD_DEFAULT) : null;
    $grupo_id = $_POST['grupo_id'];
    $cnpj = $_POST['cnpj'];
    $razao_social = $_POST['razao_social'];
    $proprietario = $_POST['proprietario'];
    $data_nascimento_proprietario = $_POST['data_nascimento_proprietario'];
    $telefone_proprietario = $_POST['telefone_proprietario'];
    $representante_legal = $_POST['representante_legal'];
    $telefone_representante_legal = $_POST['telefone_representante_legal'];
    $data_nascimento_representante = $_POST['data_nascimento_representante'];
    $status = $_POST['status'];
    
    // Atualiza a senha apenas se um novo valor for fornecido
    if ($senha) {
        $sql = "UPDATE membros SET email = ?, grupo_id = ?, cnpj = ?, razao_social = ?, proprietario = ?, data_nascimento_proprietario = ?, telefone_proprietario = ?, representante_legal = ?, telefone_representante_legal = ?, data_nascimento_representante = ?, status = ?, senha = ? WHERE id = ?";
        $params = [$email, $grupo_id, $cnpj, $razao_social, $proprietario, $data_nascimento_proprietario, $telefone_proprietario, $representante_legal, $telefone_representante_legal, $data_nascimento_representante, $status, $senha, $id];
    } else {
        $sql = "UPDATE membros SET email = ?, grupo_id = ?, cnpj = ?, razao_social = ?, proprietario = ?, data_nascimento_proprietario = ?, telefone_proprietario = ?, representante_legal = ?, telefone_representante_legal = ?, data_nascimento_representante = ?, status = ? WHERE id = ?";
        $params = [$email, $grupo_id, $cnpj, $razao_social, $proprietario, $data_nascimento_proprietario, $telefone_proprietario, $representante_legal, $telefone_representante_legal, $data_nascimento_representante, $status, $id];
    }

    // Preparando e executando a query de atualização
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute($params)) {
        // Redirecionando para o dashboard após sucesso
        header('Location: /rede/admin/admin_dashboard.php?sucesso=1');
        exit;
    } else {
        echo "Erro ao atualizar o membro.";
    }
} else {
    echo "Acesso inválido.";
}
?>

