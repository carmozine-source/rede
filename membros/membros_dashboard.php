<?php
session_start();
require_once('../conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Obtém o ID do usuário logado
$id_usuario = $_SESSION['id'];

// Consulta os dados do membro no banco
$stmt = $pdo->prepare("SELECT proprietario FROM membros WHERE id = :id");
$stmt->bindParam(':id', $id_usuario, PDO::PARAM_INT);
$stmt->execute();
$membro = $stmt->fetch(PDO::FETCH_ASSOC);

// Se não encontrar o membro, redireciona para login
if (!$membro) {
    header("Location: login.php");
    exit;
}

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
    <link rel="shortcut icon" href="https://acifranca.com.br/rede/assets/img/favicon.png" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Rede de Negócios</title>

    <style>
        .btn-sair{
            border: 1px solid #333;
           border-radius: 0px;
            color: #333;
        }

        .btn-sair:hover{
            border: 1px solid #333;
           
            color: #ffffff;
            background-color: #333;
        }

.membro-nome {
    padding-left: 5px; /* Exemplo de espaçamento */
}

        

        
    </style>
</head>
<body>

<!-- Início do Header -->
<header class="header">
  <div class="logo-container">
    <img src="../assets/img/logo-login.svg" alt="Logo" class="logo">
  </div>

  <div class="profile-container">
    <p class="membro-nome">Membro:&nbsp;<strong><?php echo htmlspecialchars($membro['proprietario']); ?></strong></p>
    <a href="../index.php">
      <button class="btn btn-sair">Sair</button>
    </a>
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
  <h3>PAINEL DE MEMBRO</h3>
  <hr>

    <h4 style="color:white; font-size: 18px; margin-left: 15px; margin-bottom: 10px;">
      <i class="fa-solid fa-database"></i> Inserir Dados
    </h4>
    <!--<a href="?pagina=indicacoes">Indicações</a>-->
    <a href="?pagina=visitas">Negócios</a>
    <hr>
    <h4 style="color:white; font-size: 18px; margin-left: 15px; margin-bottom: 10px;">
      <i class="fa-solid fa-chart-bar"></i> Relatórios
    </h4>
   <!-- <a href="?pagina=atividades">Atividades | Mês</a>-->
    <a href="?pagina=visita-mes">Negócios Realizados | Mês</a>
</div>

<!-- Fim Sidebar-->

    <div class="content" id="content">
        <?php
        $allowed_pages = [
            'indicacoes' => '../membros/indicacoes.php',
            'visitas' => '../membros/visitas.php',
            'atividades' => '../membros/atividades.php',
            'visita-mes' => '../membros/visitas-mes.php',
        ];

        if (isset($allowed_pages[$pagina_atual])) {
            include $allowed_pages[$pagina_atual];
        } else {
            echo '
            <div class="container-fluid d-flex justify-content-center align-items-center" style="height: 100vh;">
                <div class="text-center">
                    <img src="../assets/img/logo-amarela.svg" alt="Logo" style="width: 400px; margin-bottom: 30px;">
                    <h3>Bem-vindo ao painel do membro.</h3>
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
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
<script src="https://kit.fontawesome.com/7f87bcc5cf.js" crossorigin="anonymous"></script>
</body>
</html>
