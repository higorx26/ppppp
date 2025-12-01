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

// --- VARIÁVEL DE MENSAGEM ---
$message = "";

// --- PROCESSAR FORMULÁRIO DE CADASTRO ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $data_nascimento = $_POST['data_nascimento'] ?: null;
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    // Verificar se as senhas coincidem
    if ($senha !== $confirmar_senha) {
        $message = "As senhas não coincidem!";
    } else {
        // Verificar se o email já existe
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Este e-mail já está cadastrado.";
        } else {
            // Criptografar senha
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // Inserir novo usuário
            $sql = "INSERT INTO usuarios (nome, email, senha_hash, telefone, data_nascimento, tipo_usuario)
                    VALUES (?, ?, ?, ?, ?, 'cliente')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $nome, $email, $senha_hash, $telefone, $data_nascimento);

            if ($stmt->execute()) {
                header("Location: login.php");
                $message = "Cadastro realizado com sucesso! <a href='login.php'>Clique aqui para fazer login</a>.";
            } else {
                $message = "Erro ao cadastrar: " . $conn->error;
            }
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Vet Saúde</title>
    <link rel="stylesheet" href="css/style1.css">
    <style>
        body {
            background: #eef2f3;
            font-family: Arial, sans-serif;
        }
        .form-container {
            max-width: 450px;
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
        .message.success {
            background-color: #d4edda;
            color: #155724;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        .login-link a {
            color: #2b7a78;
            text-decoration: none;
        }
        .login-link a:hover {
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
        <a href="agendar.php" class="actionButton">Agendar Consulta</a>
    </nav>
</header>

<!-- Formulário de Cadastro -->
<main>
    <div class="form-container">
        <h2>Cadastrar-se - Vet Saúde</h2>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'sucesso') !== false ? 'success' : 'error' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" placeholder="(00) 00000-0000">

            <label for="data_nascimento">Data de Nascimento:</label>
            <input type="date" id="data_nascimento" name="data_nascimento">

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Digite uma senha" required>

            <label for="confirmar_senha">Confirmar Senha:</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required>

            <button type="submit">Cadastrar</button>
        </form>

        <div class="login-link">
            <p>Já tem conta? <a href="login.php">Faça login</a></p>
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
