<?php
require_once '../conexao.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verifica se é atualização ou inserção
    $isUpdate = isset($_POST['id']) && !empty($_POST['id']);

    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $user = $_POST['user'] ?? '';
    $status = isset($_POST['status']) ? (int)$_POST['status'] : 1; // default 1 para inserção

    $foto_nome = null;

    // Upload da foto (se enviada)
    $pastaUploads = '/home/francaacif/domains/acifranca.com.br/public_html/rede/uploads/fotos/';
    if (!is_dir($pastaUploads)) {
        mkdir($pastaUploads, 0777, true);
    }
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nome = uniqid() . '.' . $extensao;
        $caminhoFoto = $pastaUploads . $foto_nome;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $caminhoFoto)) {
            echo json_encode(['status' => 'error', 'message' => 'Erro ao salvar a imagem.']);
            exit;
        }
    }

    if ($isUpdate) {
        // Atualizar admin
        if ($foto_nome !== null) {
            $stmt = $pdo->prepare("UPDATE admins SET nome = :nome, email = :email, user = :user, status = :status, foto = :foto WHERE id = :id");
            $stmt->bindParam(':foto', $foto_nome);
        } else {
            $stmt = $pdo->prepare("UPDATE admins SET nome = :nome, email = :email, user = :user, status = :status WHERE id = :id");
        }
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':user', $user);
        $stmt->bindParam(':status', $status, PDO::PARAM_INT);
        $stmt->bindParam(':id', $_POST['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Administrador atualizado com sucesso!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Erro ao atualizar administrador.']);
        }
    } else {
        // Inserir admin
        $senha = password_hash($_POST['senha'] ?? '', PASSWORD_DEFAULT);
        $role = 'admin';

        $stmt = $pdo->prepare("INSERT INTO admins (nome, email, senha, user, foto, status, role) 
                               VALUES (:nome, :email, :senha, :user, :foto, :status, :role)");
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha);
        $stmt->bindParam(':user', $user);
        $stmt->bindParam(':foto', $foto_nome);
        $stmt->bindParam(':status', $status, PDO::PARAM_INT);
        $stmt->bindParam(':role', $role);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Administrador inserido com sucesso!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Erro ao inserir administrador.']);
        }
    }
}

