<?php
require_once __DIR__ . '/../../conexao.php';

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
    
    // Verifica se foi enviada uma nova foto
    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto'];
        $extensao = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $novoNome = uniqid() . '.' . $extensao;
        $destino = '../../uploads/fotos/' . $novoNome;
        
        if (move_uploaded_file($foto['tmp_name'], $destino)) {
            $fotoNome = $novoNome;
        } else {
            die("Erro ao enviar a foto.");
        }
    } else {
        $stmt = $pdo->prepare("SELECT foto FROM membros WHERE id = ?");
        $stmt->execute([$id]);
        $fotoNome = $stmt->fetchColumn();
    }

    $sql = "UPDATE membros SET email = ?, grupo_id = ?, cnpj = ?, razao_social = ?, proprietario = ?, data_nascimento_proprietario = ?, telefone_proprietario = ?, representante_legal = ?, telefone_representante_legal = ?, data_nascimento_representante = ?, status = ?, foto = ?";
    
    // Atualiza a senha apenas se um novo valor for fornecido
    if ($senha) {
        $sql .= ", senha = ?";
    }
    
    $sql .= " WHERE id = ?";

    $params = [$email, $grupo_id, $cnpj, $razao_social, $proprietario, $data_nascimento_proprietario, $telefone_proprietario, $representante_legal, $telefone_representante_legal, $data_nascimento_representante, $status, $fotoNome];
    
    if ($senha) {
        $params[] = $senha;
    }
    
    $params[] = $id;
    
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute($params)) {
        header('Location: lista_membros.php?sucesso=1');
        exit;
    } else {
        echo "Erro ao atualizar o membro.";
    }
} else {
    echo "Acesso inválido.";
}
