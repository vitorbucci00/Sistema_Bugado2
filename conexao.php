<?php
// corrigi e coloquei tudo $server, pois estava um diferente do outro.
$server = "localhost";
$user = "root";
$pass = "root";
$db   = "manutencao";

$conn = mysqli_connect($server, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>