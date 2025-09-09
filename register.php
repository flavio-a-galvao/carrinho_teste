<?php
session_start();
require "db.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $hash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO clientes (nome,email,senha) VALUES (?,?,?)");
    $stmt->bind_param("sss",$nome,$email,$hash);

    if ($stmt->execute()) {
        $_SESSION['cliente_id'] = $conn->insert_id;
        $_SESSION['cliente_nome'] = $nome;
        header("Location: index.php");
        exit;
    } else {
        $erro = "Erro ao cadastrar. Email já pode estar cadastrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Cadastro</h1>
<div class="container">
<?php if($erro) echo "<p style='color:red;'>$erro</p>"; ?>
<form method="post">
<label>Nome:</label><br>
<input type="text" name="nome" required><br><br>
<label>Email:</label><br>
<input type="email" name="email" required><br><br>
<label>Senha:</label><br>
<input type="password" name="senha" required><br><br>
<button type="submit" class="btn">Cadastrar</button>
</form>
<p>Já tem conta? <a href="login.php">Login aqui</a></p>
</div>
</body>
</html>
