<?php
session_start();
require "db.php";

$senha = "admin123";
$hash = password_hash($senha, PASSWORD_DEFAULT);
//echo $hash;


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $admin = $res->fetch_assoc();
        if (password_verify($senha, $admin['senha'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nome'] = $admin['nome'];
            header("Location: admin_pedidos.php");
            exit;
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Admin não encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Login Admin</h1>
<div class="container">
<?php if (!empty($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
<form method="post">
<label>Email:</label><br>
<input type="email" name="email" required><br><br>
<label>Senha:</label><br>
<input type="password" name="senha" required><br><br>
<button type="submit" class="btn">Entrar</button>
</form>
</div>
</body>
</html>
