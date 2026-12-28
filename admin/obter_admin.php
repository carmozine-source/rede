<?php
require_once '../conexao.php';
header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'ID inválido']);
    exit;
}

$id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT id, nome, email, user, status FROM admins WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        echo json_encode($admin);
    } else {
        echo json_encode(['error' => 'Administrador não encontrado']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erro ao buscar administrador: ' . $e->getMessage()]);
}
?>
