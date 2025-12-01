<?php
session_start();
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "vet_saude_form");

$id = intval($_GET['id']);
$usuario = $conn->query("SELECT * FROM usuarios WHERE id = $id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $tipo = $_POST['tipo_usuario'];

    $sql = "UPDATE usuarios SET nome=?, telefone=?, tipo_usuario=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nome, $telefone, $tipo, $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}
?>
<form method="POST">
    <h2>Editar Usuário</h2>
    <input type="text" name="nome" value="<?= $usuario['nome'] ?>">
    <input type="text" name="telefone" value="<?= $usuario['telefone'] ?>">
    <select name="tipo_usuario">
        <option value="cliente" <?= $usuario['tipo_usuario'] == 'cliente' ? 'selected' : '' ?>>Cliente</option>
        <option value="admin" <?= $usuario['tipo_usuario'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
    </select>
    <button type="submit">Salvar</button>
</form>
