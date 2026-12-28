<?php

session_start();
require_once('../conexao.php');

// Exemplo de consulta
$stmt = $pdo->query("SELECT * FROM admins");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Verifica se o usuário está logado
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Obtém o ID do usuário logado
$id_usuario = $_SESSION['id'];

// Consulta os dados do usuário no banco
$stmt = $pdo->prepare("SELECT nome, foto FROM admins WHERE id = :id");
$stmt->bindParam(':id', $id_usuario, PDO::PARAM_INT);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Se não encontrar usuário, redireciona para login
if (!$usuario) {
    header("Location: login.php");
    exit;
}

// Caminho relativo para a URL das fotos
$diretorio_fotos_url = '/rede/uploads/fotos/';

// Caminho absoluto no servidor para verificação de arquivo
$diretorio_fotos_abs = $_SERVER['DOCUMENT_ROOT'] . '/rede/uploads/fotos/';

// Verifica se existe foto e se o arquivo físico existe
$foto_perfil = (!empty($usuario['foto']) && file_exists($diretorio_fotos_abs . $usuario['foto'])) 
    ? $diretorio_fotos_url . htmlspecialchars($usuario['foto']) 
    : '/rede/assets/img/default-user.png';

// Captura a página atual de forma segura
$pagina_atual = isset($_GET['pagina']) ? $_GET['pagina'] : '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="shortcut icon" href="../assets/img/favicon.ico" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>REDE DE NEGÓCIOS</title>
</head>
<body>

<!-- Início do Header -->
<header>
    <div>
        <img src="../assets/img/logo-login.svg" alt="Logo" style="width: 200px;">
    </div>
    <div style="position: relative; display: inline-block;">
        <img 
            src="<?php echo $foto_perfil; ?>"  
            style="width: 50px; height: 50px; border-radius: 50%; cursor: pointer;"
            onclick="toggleDropdown()">
        <div id="profileDropdown" style="display: none; position: absolute; top: 60px; right: 0; width: 200px; background: white; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 10px; padding: 10px; z-index: 100;">
            <p><?php echo htmlspecialchars($usuario['nome']); ?></p>
            <a href="../index.php" style="color: #007BFF; text-decoration: none;">Sair</a>
        </div>
    </div>
</header>
<!-- Fim header -->

<!-- Div para o Botão de Menu -->
<div class="menu-btn-container">
    <button id="menu-btn">
        <i class="fa-solid fa-bars" style="font-size: 30px; color: #fff;"></i>
    </button>
</div>



<!-- Início Seção -->
<section class="main">
    <div class="sidebar">
        <h3>PAINEL ADMINISTRATIVO</h3>
        <h4 style="color:white; font-size: 18px; margin-left: 15px; margin-bottom: 10px;"><i class="fa-solid fa-user-tie"></i> Administradores</h4>
        <a href="?pagina=inserir_admin">Inserir Administrador</a>
        <a href="?pagina=editar_admin">Editar Administrador</a>
        <a href="?pagina=deletar_admin">Deletar Administrador</a>
        <hr>
        <h4 style="color:white; font-size: 18px; margin-left: 15px; margin-bottom: 10px;"><i class="fa-solid fa-user"></i> Membros</h4>
        <a href="?pagina=inserir_membro">Inserir Membro</a>
        <a href="?pagina=lista_membros">Editar Membro</a>
        <a href="?pagina=deletar_membro">Deletar Membro</a>
        <a href="?pagina=frequencia"> Frequência</a>
        <hr>
        <h4 style="color:white; font-size: 18px; margin-left: 15px; margin-bottom: 10px;"><i class="fa-solid fa-people-group"></i> Grupos</h4>
        <a href="?pagina=inserir_grupo">Inserir Grupo</a>
        <hr>
        <h4 style="color:white; font-size: 18px; margin-left: 15px; margin-bottom: 10px;"><i class="fa-solid fa-chart-bar"></i> Relatórios</h4>
        <a href="?pagina=membros"> Membros</a>
        <!--<a href="?pagina=atividades"> Atividades</a>-->
        <a href="?pagina=visitas"> Visitas</a>
        <a href="?pagina=relatorio-frequencia"> Relatório de Frequência</a>
        <hr>
    </div><!-- Fim Sidebar-->

    <div class="content" id="content">
        <?php
      $allowed_pages = [
    'inserir_admin' => 'inserir_admin.php',
    'editar_admin' => 'editar_admin.php',
    'deletar_admin' => 'deletar_admin.php',
    'inserir_membro' => 'membros/inserir_membro.php',
    'lista_membros' => 'membros/lista_membros.php',
    'deletar_membro' => 'membros/deletar_membro.php',
    'inserir_grupo' => 'grupos/inserir_grupo.php',
    'editar_grupo' => 'grupos/editar_grupo.php',
    'deletar_grupo' => 'grupos/deletar_grupo.php',
    'frequencia' => '../relatorios/frequencia_membros.php',
    'membros' => '../relatorios/membros_por_grupo.php',
    'atividades' => '../relatorios/atividades_membros.php',
    'visitas' => '../relatorios/visitas_membros.php',
    'relatorio-frequencia' => '../relatorios/relatorio_frequencia.php',
    'relatorio_grupo' => '../relatorios/relatorio_grupo.php', // ← ADICIONE ESTA LINHA
];


        if (isset($allowed_pages[$pagina_atual])) {
            include $allowed_pages[$pagina_atual];
        } else {
            echo '
            <div class="container-fluid d-flex justify-content-center align-items-center" style="height: 100vh;">
                <div class="text-center">
                <img src="../assets/img/logo-amarela.svg" alt="Logo" style="width: 400px; margin-bottom: 30px;">
                    <h3>Bem-vindo ao painel administrativo.</h3>
                </div>
            </div>';
        }
        ?>
    </div>
</section>

<script>
    // Alterna a classe "open" da sidebar quando o botão de menu for clicado
    const sidebar = document.querySelector('.sidebar');
    const links = document.querySelectorAll('.sidebar a');
    
    // Função para alternar a visibilidade da sidebar
    function toggleSidebar() {
        sidebar.classList.toggle('open');
    }

    // Evento para clicar no botão e expandir a sidebar (você pode criar um botão de menu no HTML)
    document.getElementById('menu-btn').addEventListener('click', toggleSidebar);

    // Fecha a sidebar ao clicar em qualquer link
    links.forEach(link => {
        link.addEventListener('click', () => {
            sidebar.classList.remove('open'); // Fecha a sidebar ao clicar no item
        });
    });
</script>

<!-- Fim Seção -->

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

window.addEventListener('click', function (e) {
    const dropdown = document.getElementById('profileDropdown');
    if (!dropdown.contains(e.target) && e.target !== dropdown.previousElementSibling) {
        dropdown.style.display = 'none';
    }
});

// Usando Delegação de Eventos para Manipulação de Click
$(document).ready(function () {
    // Ação ao clicar no botão "Deletar"
    $(document).on('click', '.btn-danger', function() {
        var membroId = $(this).data('id'); // Pega o ID do membro a ser deletado
        
        // Definir o valor do ID no campo escondido do formulário
        $('#delete_id').val(membroId);
        
        // Exibir o modal de confirmação
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });

    // Envio do formulário para deletar o membro
    $('#deleteForm').submit(function(event) {
        event.preventDefault();
        var id = $('#delete_id').val();
        
        // Requisição AJAX para excluir o membro
        fetch('excluir_membro.php', {
            method: 'POST',
            body: new URLSearchParams('id=' + id)
        })
        .then(response => response.json())
        .then(data => {
            const messageDiv = document.getElementById('message');
            if (data.success) {
                messageDiv.innerHTML = '<div class="alert alert-success">Membro deletado com sucesso!</div>';
            } else {
                messageDiv.innerHTML = '<div class="alert alert-danger">Erro ao deletar membro.</div>';
            }
            // Atualiza a página após 2 segundos
            setTimeout(function() {
                location.reload();
            }, 2000);

            // Fechar o modal
            var deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            deleteModal.hide();
        })
        .catch(error => console.error('Erro:', error));
    });
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
<script src="https://kit.fontawesome.com/7f87bcc5cf.js" crossorigin="anonymous"></script>
</body>
</html>
