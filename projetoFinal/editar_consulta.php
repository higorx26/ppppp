<?php
session_start();
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "vet_saude_form");

$id = intval($_GET['id']);
$consulta = $conn->query("SELECT * FROM consultas WHERE id = $id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
?>
<form method="POST">
    <h2>Editar Consulta</h2>
    <input type="text" name="nome_tutor" value="<?= $consulta['nome_tutor'] ?>">
    <input type="email" name="email" value="<?= $consulta['email'] ?>">
    <input type="text" name="telefone" value="<?= $consulta['telefone'] ?>">
    <input type="text" name="nome_animal" value="<?= $consulta['nome_animal'] ?>">
    <input type="date" name="data_consulta" value="<?= $consulta['data_consulta'] ?>">
    <input type="time" name="horario_consulta" value="<?= $consulta['horario_consulta'] ?>">
    <button type="submit">Salvar</button>
</form>
