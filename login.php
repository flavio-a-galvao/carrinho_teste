<?php
session_start();
require "db.php";

$erro = "";
$mensagem = $_SESSION['msg'] ?? "";
unset($_SESSION['msg']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT * FROM clientes WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $cliente = $res->fetch_assoc();
        if (password_verify($senha, $cliente['senha'])) {
            $_SESSION['cliente_id'] = $cliente['id'];
            $_SESSION['cliente_nome'] = $cliente['nome'];

            if (!empty($_SESSION['url_redirecionamento'])) {
                $url = $_SESSION['url_redirecionamento'];
                unset($_SESSION['url_redirecionamento']);
                header("Location: $url");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Cliente não encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Login</h1>
<div class="container">
<?php 
if ($mensagem) echo "<p style='color:red;'>$mensagem</p>";
if ($erro) echo "<p style='color:red;'>$erro</p>";
?>
<form method="post">
<label>Email:</label><br>
<input type="email" name="email" required><br><br>
<label>Senha:</label><br>
<input type="password" name="senha" required><br><br>
<button type="submit" class="btn">Entrar</button>
</form>
<p>Não tem conta? <a href="register.php">Cadastre-se aqui</a></p>
</div>
</body>
</html>
