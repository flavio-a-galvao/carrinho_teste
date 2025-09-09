<?php
session_start();
require "db.php";

if (!isset($_SESSION['cliente_id'])) {
    $_SESSION['msg'] = "Você precisa fazer login para finalizar a compra.";
    $_SESSION['url_redirecionamento'] = "finalizar.php";
    header("Location: login.php");
    exit;
}

$produtos = [
    1 => ["nome"=>"Camisa","preco"=>50.00],
    2 => ["nome"=>"Calça","preco"=>80.00],
    3 => ["nome"=>"Tênis","preco"=>120.00]
];

$carrinho = $_SESSION['carrinho'] ?? [];
if (empty($carrinho)) {
    header("Location: carrinho.php");
    exit;
}

$total = 0;
foreach($carrinho as $id => $qtd){
    $total += $produtos[$id]['preco'] * $qtd;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Finalizar Pedido</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Finalizar Pedido</h1>
<div class="container">
<p>Olá, <strong><?= $_SESSION['cliente_nome'] ?></strong></p>
<p>Resumo do pedido: R$ <?= number_format($total,2,',','.') ?></p>

<form action="salvar_pedido.php" method="post">
<label>Forma de Pagamento:</label><br>
<select name="pagamento" required>
<option value="Cartão">Cartão</option>
<option value="Pix">Pix</option>
<option value="Boleto">Boleto</option>
</select><br><br>
<button type="submit" class="btn">Finalizar Pedido</button>
</form>
<br>
<a href="carrinho.php" class="btn">Voltar ao Carrinho</a>
</div>
</body>
</html>
