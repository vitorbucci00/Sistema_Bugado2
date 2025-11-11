<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM clientes WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $cpf = trim($_POST['cpf']);
    // Validação dos campos obrigatórios
    if (empty($nome) || empty($cpf)) {
        echo '<p style="color:red;">Nome e CPF são obrigatórios.</p>';
    } else {
        // Verifica se o CPF já existe para outro cliente
        $sql_check = "SELECT id FROM clientes WHERE cpf = '" . mysqli_real_escape_string($conn, $cpf) . "' AND id != $id";
        $result_check = mysqli_query($conn, $sql_check);
        if (mysqli_num_rows($result_check) > 0) {
            echo '<p style="color:red;">CPF já cadastrado para outro cliente.</p>';
        } else {
            $sql_update = "UPDATE clientes SET nome = '" . mysqli_real_escape_string($conn, $nome) . "', cpf = '" . mysqli_real_escape_string($conn, $cpf) . "' WHERE id = $id";
            if (mysqli_query($conn, $sql_update)) {
                header('Location: index.php');
                exit;
            } else {
                echo '<p style="color:red;">Erro ao atualizar cliente.</p>';
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Cliente</title>
</head>
<body>
  <h1>Editar</h1>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo htmlspecialchars($row['nome']); ?>" required></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo htmlspecialchars($row['cpf']); ?>" required></label><br><br>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>
