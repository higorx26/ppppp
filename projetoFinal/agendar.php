<?php
// --- CONFIGURAÇÃO DE CONEXÃO COM O BANCO ---
$servername = "localhost";
$username = "root";     // padrão do XAMPP
$password = "";         // padrão (sem senha)
$dbname = "vet_saude_form";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// --- VARIÁVEL PARA MENSAGEM ---
$message = "";

// --- PROCESSAR O FORMULÁRIO ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_tutor = $_POST['nome_tutor'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $nome_animal = $_POST['nome_animal'];
    $data_consulta = $_POST['data_consulta'];
    $horario_consulta = $_POST['horario_consulta'];

    // Preparar a query
    $sql = "INSERT INTO consultas (nome_tutor, email, telefone, nome_animal, data_consulta, horario_consulta)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nome_tutor, $email, $telefone, $nome_animal, $data_consulta, $horario_consulta);

    if ($stmt->execute()) {
        $message = " Consulta agendada com sucesso!";
    } else {
        $message = " Erro ao agendar: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Consulta - Vet Saúde</title>
    <link rel="stylesheet" href="css/style1.css">
    <style>
        body {
            background: #eef2f3;
            font-family: Arial, sans-serif;
        }
        .form-container {
            max-width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            text-align: center;
            color: #2b7a78;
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
    </style>
</head>
<body>

<!-- cabecalho -->
    <header>
        <!-- barra de navegação -->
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
            <a href="agendar.php" class="actionButton" id="agendar-btn-nav">Agendar Consulta</a>
        </nav>
    </header>

<!-- corpo do site -->
<main>
<div class="form-container">
    <h2>Agendar Consulta - Vet Saúde</h2>

    <?php if($message): ?>
        <div class="message <?= strpos($message, 'Erro') ? 'error' : 'success' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nome_tutor">Nome do Tutor:</label>
        <input type="text" id="nome_tutor" name="nome_tutor" placeholder="Nome do Tutor" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" placeholder="Email" required>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" placeholder="Telefone" required>

        <label for="nome_animal">Nome do Animal:</label>
        <input type="text" id="nome_animal" name="nome_animal" placeholder="Nome do Animal" required>

        <label for="data_consulta">Data da Consulta:</label>
        <input type="date" id="data_consulta" name="data_consulta" required>

        <label for="horario_consulta">Horário da Consulta:</label>
        <input type="time" id="horario_consulta" name="horario_consulta" required>

        <button type="submit">Agendar</button>
    </form>
</div>

</main>

    <!-- Footer Vet Saúde -->
   <footer class="footer">
  <div class="footer-container">
    <!-- Sobre -->
    <div class="footer-section">
      <h3>Vet Saúde</h3>
      <p>Cuidados de qualidade para o seu melhor amigo. Atendimento especializado e carinho com todos os pets.</p>
    </div>

    <!-- Contato -->
    <div class="footer-section">
      <h4>Contato</h4>
      <p>Email: contato@vetsaude.com</p>
      <p>Telefone: (11) 1234-5678</p>
      <p>Endereço: Rua dos Animais, 123, São Paulo - SP</p>
    </div>
  </div>

  <!-- Direitos -->
  <div class="footer-bottom">
    <p> &copy; 2025 Vet Saúde. Todos os direitos reservados.</p>
  </div>
</footer>

</body>
</html>