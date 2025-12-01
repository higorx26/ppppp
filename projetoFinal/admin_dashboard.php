<?php
// --- INICIAR SESSÃO ---
session_start();

// Verifica se o usuário é admin
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// --- CONEXÃO COM BANCO ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vet_saude_form";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// --- EXCLUIR CONSULTA ---
if (isset($_GET['del_consulta'])) {
    $id = intval($_GET['del_consulta']);
    $conn->query("DELETE FROM consultas WHERE id = $id");
    header("Location: admin_dashboard.php");
    exit;
}

// --- EXCLUIR USUÁRIO ---
if (isset($_GET['del_usuario'])) {
    $id = intval($_GET['del_usuario']);
    $conn->query("DELETE FROM usuarios WHERE id = $id");
    header("Location: admin_dashboard.php");
    exit;
}

// --- EDITAR CONSULTA ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar_consulta'])) {
    $id = $_POST['id'];
    $nome_tutor = $_POST['nome_tutor'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $nome_animal = $_POST['nome_animal'];
    $data_consulta = $_POST['data_consulta'];
    $horario_consulta = $_POST['horario_consulta'];

    $sql = "UPDATE consultas SET nome_tutor=?, email=?, telefone=?, nome_animal=?, data_consulta=?, horario_consulta=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $nome_tutor, $email, $telefone, $nome_animal, $data_consulta, $horario_consulta, $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

// --- CONSULTAR DADOS ---
$usuarios = $conn->query("SELECT * FROM usuarios");
$consultas = $conn->query("SELECT * FROM consultas");

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Administrativo - Vet Saúde</title>
<link rel="stylesheet" href="css/style1.css">
<style>
    body {
        background: #eef2f3;
        font-family: Arial, sans-serif;
    }
    .container {
        max-width: 1200px;
        margin: 40px auto;
        background: #fff;
        padding: 20px 30px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #2b7a78;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        padding: 10px;
        border: 1px solid #ccc;
        text-align: left;
    }
    th {
        background-color: #2b7a78;
        color: white;
    }
    a.btn {
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        margin: 0 2px;
    }
    a.editar {
        background: #f0ad4e;
        color: #fff;
    }
    a.excluir {
        background: #d9534f;
        color: #fff;
    }
    a.editar:hover { background: #ec971f; }
    a.excluir:hover { background: #c9302c; }
    .logout {
        text-align: right;
        margin-bottom: 15px;
    }
    .logout a {
        color: #d9534f;
        text-decoration: none;
        font-weight: bold;
    }
</style>
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">
            <img src="imagem/PegadaIcon.png" alt="">
            VetSaúde
        </div>
        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="servicos.html">Serviços</a></li>
            <li><a href="sobrenos.html">Sobre Nós</a></li>
        </ul>
        <a href="logout.php" class="actionButton">Sair</a>
    </nav>
</header>

<main>
<div class="container">
    <div class="logout">
        <p>👋 Bem-vindo, <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong> (Admin)</p>
        <a href="logout.php">Sair da conta</a>
    </div>

    <h2>Consultas Agendadas</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Tutor</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Animal</th>
            <th>Data</th>
            <th>Hora</th>
            <th>Ações</th>
        </tr>
        <?php while($c = $consultas->fetch_assoc()): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['nome_tutor']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['telefone']) ?></td>
            <td><?= htmlspecialchars($c['nome_animal']) ?></td>
            <td><?= htmlspecialchars($c['data_consulta']) ?></td>
            <td><?= htmlspecialchars($c['horario_consulta']) ?></td>
            <td>
                <a href="editar_consulta.php?id=<?= $c['id'] ?>" class="btn editar">Editar</a>
                <a href="?del_consulta=<?= $c['id'] ?>" class="btn excluir" onclick="return confirm('Deseja realmente excluir esta consulta?')">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Usuários Cadastrados</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Tipo</th>
            <th>Ações</th>
        </tr>
        <?php while($u = $usuarios->fetch_assoc()): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['telefone']) ?></td>
            <td><?= htmlspecialchars($u['tipo_usuario']) ?></td>
            <td>
                <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn editar">Editar</a>
                <a href="?del_usuario=<?= $u['id'] ?>" class="btn excluir" onclick="return confirm('Deseja realmente excluir este usuário?')">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</main>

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
