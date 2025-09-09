<?php
$servername = "localhost";
$username = "root";
$password = ""; // Coloque sua senha do MySQL
$dbname = "loja_php";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
