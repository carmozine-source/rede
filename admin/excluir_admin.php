<?php
require_once '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    // Deleta o administrador do banco de dados
    $stmt = $pdo->prepare("DELETE FROM admins WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        // Retorna sucesso em formato JSON
        echo json_encode(['success' => true]);
    } else {
        // Retorna erro em formato JSON
        echo json_encode(['success' => false]);
    }
}
?>
