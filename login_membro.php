<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // === RECAPTCHA CONFIG ===
    $recaptchaSecret = '6Ld7n4IrAAAAAMTwJjPYzwFDU19wStTc6ad46r_i'; // Chave secreta de teste do Google
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

    $recaptchaURL = 'https://www.google.com/recaptcha/api/siteverify';
    $recaptcha = file_get_contents($recaptchaURL . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
    $recaptcha = json_decode($recaptcha);

    if (!$recaptcha || !$recaptcha->success) {
        $erro = "Por favor, confirme que você não é um robô.";
    } else {
        // === LOGIN ===
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        // Conexão com o banco de dados
    $host = 'localhost';
    $dbname = 'francaacif_2025';
    $user = 'francaacif_2025';
    $password = 'gURHzegbUSyA8yhJUrUJ';

        try {
            $pdo = new PDO("mysql:host=$host;port=3307;dbname=$dbname;charset=utf8", $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro ao conectar ao banco de dados: " . $e->getMessage());
        }

        // Consulta na tabela membros para obter os dados do usuário
        $stmt = $pdo->prepare("SELECT id, razao_social, senha, status, 'membro' AS tipo FROM membros WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica se encontrou o usuário
        if ($usuario) {
            // Verifica a senha e o status
            if (password_verify($senha, $usuario['senha'])) {
                if ($usuario['status'] == 0) {
                    $erro = "Sua conta está inativa. Entre em contato com o administrador.";
                } else {
                    $_SESSION['id'] = $usuario['id'];
                    $_SESSION['membro_id'] = $usuario['id']; // Armazena o ID do membro para uso futuro
                    $_SESSION['nome'] = $usuario['razao_social'];
                    $_SESSION['tipo'] = $usuario['tipo'];
                    header("Location: membros/membros_dashboard.php");
                    exit;
                }
            } else {
                $erro = "Senha incorreta!";
            }
        } else {
            $erro = "E-mail não encontrado!";
        }
    }
}
?>


<!doctype html>
<html lang="br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Membro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="assets/img/favicon.ico" />
  <style>
    body {
      background-image: url('assets/img/bg-login.png'); 
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-position: center;
      font-family: "Montserrat", serif;
      height: 100vh;
      margin: 0;
    }
    .container {
      height: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 15px;
    }
    .row {
      display: flex;
      justify-content: center;
      width: 100%;
    }
    .logo {
      background-color: rgba(255, 202, 57, 1.0);
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      padding: 30px;
      border-radius: 0px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      height: 100%;
    }
    .logo img {
      width: 260px;
      height: auto;
    }
    .entrada {
      background-color: rgba(255, 255, 255, 1.0);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      flex-direction: column;
      text-align: left;
      padding: 30px;
      border-radius: 0px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      height: 100%;
    }
    .btn-entrar {
      background-color: #FFCA39;
      color: #ffffff;
      padding: 10px;
      margin-top: 15px;
      border: none;
      border-radius: 0px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
      width: 100%;
    }
    .btn-entrar:hover {
      background-color: #F9B82F;
      transform: scale(1.05);
      color: #ffffff;
    }
    input {
      width: 100%;
      border: none;
      padding: 10px;
      margin-bottom: 10px;
      background-color: #ebebeb;
      border-radius: 5px;
    }
    a {
      text-decoration: none;
      font-size: 0.9rem;
      color: #1c00b9;
      margin-top: 10px;
    }
    .alert {
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <div class="container text-center">
    <div class="row justify-content-center g-3 w-100">
      <div class="col-sm-12 col-md-6 col-lg-4">
        <div class="logo">
          <h3><strong>Bem-vindo!</strong></h3><br>
          <img src="assets/img/logo-login.svg" alt="Logo"><br>
          <p>Conecte-se e aproveite os recursos disponíveis.</p>
        </div>
      </div>

      <div class="col-sm-12 col-md-6 col-lg-4">
        <div class="entrada">
          <h3><strong>Login</strong></h3>
          <form method="POST" action="login_membro.php">
            <label for="email">Usuário:</label>
            <input type="text" id="email" name="email" placeholder="Digite seu usuário" required>
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
             <div class="g-recaptcha" data-sitekey="6Ld7n4IrAAAAAJjXGoDyS8w4TA1sz3kYJ3PIBKpv"></div>
            <button type="submit" class="btn btn-entrar">ENTRAR</button>
            <a href="https://wa.me/5516999730189?text=Ol%C3%A1%2C%20esqueci%20minha%20senha%20para%20logar%20no%20sistema%20da%20Rede%20de%20Neg%C3%B3cios%21" target="_blank">*Esqueci minha senha</a> | <a href="https://acifranca.com.br/rede/"> Voltar</a>
          </form>

          <?php if (isset($erro)) { ?>
            <div class="alert alert-danger" role="alert">
              <?php echo $erro; ?>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
   <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
