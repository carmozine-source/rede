<?php
$pasta = '/home/francaacif/domains/acifranca.com.br/public_html/rede/uploads/fotos/';
echo "<p><strong>Caminho absoluto da pasta:</strong> $pasta</p>";

$imagens = [];

if (is_dir($pasta)) {
    $arquivos = scandir($pasta);
    echo "<p>Arquivos encontrados na pasta:</p><pre>" . print_r($arquivos, true) . "</pre>";
    foreach ($arquivos as $arquivo) {
        if (in_array(strtolower(pathinfo($arquivo, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $imagens[] = $arquivo;
        }
    }

    if (count($imagens) > 0) {
        echo "<div>";
        foreach ($imagens as $img) {
            $url = "/rede/uploads/fotos/" . $img; // caminho relativo para a URL
            echo "<img src=\"$url\" alt=\"$img\" style=\"max-width:150px; margin:5px;\" />";
        }
        echo "</div>";
    } else {
        echo "<p>Nenhuma imagem encontrada.</p>";
    }
} else {
    echo "<p><strong>Erro: pasta não existe.</strong></p>";
}
?>
