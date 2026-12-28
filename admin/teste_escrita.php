<?php
$arquivo = '../uploads/fotos/teste.txt';
file_put_contents($arquivo, "Teste de escrita em " . date('d/m/Y H:i:s'));
echo file_exists($arquivo) ? "✅ Arquivo criado com sucesso." : "❌ Erro ao escrever na pasta.";
?>
