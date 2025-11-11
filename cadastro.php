<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $cpf = trim($_POST['cpf']);
    
    // Validação dos campos obrigatórios
    if (empty($nome) || empty($cpf)) {
        echo '<p style="color:red;">Nome e CPF são obrigatórios.</p>';
    } else {
        // Verifica se o CPF já existe
        $sql_check = "SELECT id FROM clientes WHERE cpf = '" . mysqli_real_escape_string($conn, $cpf) . "'";
        $result_check = mysqli_query($conn, $sql_check);
        if (mysqli_num_rows($result_check) > 0) {
            echo '<p style="color:red;">CPF já cadastrado.</p>';
        } else {
            $sql = "INSERT INTO clientes (nome, cpf) VALUES ('" . mysqli_real_escape_string($conn, $nome) . "', '" . mysqli_real_escape_string($conn, $cpf) . "')";
            if (mysqli_query($conn, $sql)) {
                header('Location: index.php');
                exit;
            } else {
                echo '<p style="color:red;">Erro ao cadastrar cliente.</p>';
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastro</title>
</head>
<body>
  <h1>Cadastrar Cliente</h1>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" required></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" required></label><br><br>
    <button type="submit">Salvar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>
