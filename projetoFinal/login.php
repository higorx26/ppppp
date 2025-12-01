<?php
// --- CONFIGURAÇÃO DE CONEXÃO COM O BANCO ---
$servername = "localhost";
$username = "root"; // padrão XAMPP
$password = "";     // sem senha
$dbname = "vet_saude_form";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// --- INICIAR SESSÃO ---
session_start();

// --- VARIÁVEL DE MENSAGEM ---
$message = "";

// --- PROCESSAR LOGIN ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    // Consulta o usuário no banco
    $sql = "SELECT id, nome, email, senha_hash, tipo_usuario FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Verifica se encontrou o usuário
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verifica senha
        if (password_verify($senha, $user['senha_hash'])) {
            // Armazenar dados na sessão
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['tipo_usuario'] = $user['tipo_usuario'];

            // Redireciona dependendo do tipo de usuário
            if ($user['tipo_usuario'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: agendar.php");
            }
            exit;
        } else {
            $message = "Senha incorreta.";
        }
    } else {
        $message = "E-mail não encontrado.";
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Vet Saúde</title>
    <link rel="stylesheet" href="css/style1.css">
    <style>
        body {
            background: #eef2f3;
            font-family: Arial, sans-serif;
        }
        .form-container {
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 25px 35px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            text-align: center;
            color: #2b7a78;
            margin-bottom: 20px;
        }
        .form-container label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        .form-container input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-container button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #2b7a78;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #205f5c;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 4px;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .register-link {
            text-align: center;
            margin-top: 15px;
        }
        .register-link a {
            color: #2b7a78;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Cabeçalho -->
<header>
    <nav class="navbar">
        <div class="logo">
            <img src="imagem/PegadaIcon.png" alt="">
            VetSaúde
        </div>
        <ul class="nav-links">
            <li class="homeButton"><a href="index.html">Home</a></li>
            <li><a href="servicos.html">Serviços</a></li>
            <li><a href="sobrenos.html">Sobre Nós</a></li>
        </ul>
    </nav>
</header>

<!-- Formulário de Login -->
<main>
    <div class="form-container">
        <h2>Login - Vet Saúde</h2>

        <?php if ($message): ?>
            <div class="message error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

            <button type="submit">Entrar</button>
        </form>

        <div class="register-link">
            <p>Não tem conta? <a href="cadastro.php">Cadastre-se aqui</a></p>
        </div>
    </div>
</main>

<!-- Rodapé -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h3>Vet Saúde</h3>
            <p>Cuidados de qualidade para o seu melhor amigo. Atendimento especializado e carinho com todos os pets.</p>
        </div>
        <div class="footer-section">
            <h4>Contato</h4>
            <p>Email: contato@vetsaude.com</p>
            <p>Telefone: (11) 1234-5678</p>
            <p>Endereço: Rua dos Animais, 123, São Paulo - SP</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 Vet Saúde. Todos os direitos reservados.</p>
    </div>
</footer>

</body>
</html>
