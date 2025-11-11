<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = intval($_GET['id']);

// Confirmação antes de excluir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "DELETE FROM clientes WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
        exit;
    } else {
        echo '<p style="color:red;">Erro ao excluir cliente.</p>';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Excluir Cliente</title>
</head>
<body>
  <h1>Excluir Cliente</h1>
  <p>Tem certeza que deseja excluir este cliente?</p>
  <form method="post">
    <button type="submit">Confirmar Exclusão</button>
    <a href="index.php">Cancelar</a>
  </form>
</body>
</html>