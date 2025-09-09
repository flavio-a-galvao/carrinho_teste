<?php
session_start();

$produtos = [
    1 => ["nome" => "Camisa", "preco" => 50.00],
    2 => ["nome" => "Calça", "preco" => 80.00],
    3 => ["nome" => "Tênis", "preco" => 120.00]
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Lojinha PHP</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Produtos</h1>
<div class="container">
<?php foreach($produtos as $id => $produto): ?>
    <div class="produto">
        <h2><?= $produto['nome'] ?></h2>
        <p>Preço: R$ <?= number_format($produto['preco'],2,',','.') ?></p>
        <?php if(isset($_SESSION['cliente_id'])): ?>
            <a href="adicionar.php?id=<?= $id ?>" class="btn">Adicionar ao carrinho</a>
        <?php else: ?>
            <a href="login.php" class="btn">Login para adicionar</a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</div>
<div style="text-align:center; margin-top:20px;">
    <?php if(isset($_SESSION['cliente_id'])): ?>
        <a href="carrinho.php" class="btn">Ver Carrinho</a> |
        <a href="pedidos.php" class="btn">Meus Pedidos</a> |
        <a href="logout.php" class="btn">Sair</a>
    <?php else: ?>
        <a href="login.php" class="btn">Login</a> |
        <a href="register.php" class="btn">Cadastrar</a>
    <?php endif; ?>
</div>
</body>
</html>
