<?php
session_start();

if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$acao = $_GET['acao'] ?? "";

if (!isset($_SESSION['carrinho'][$id])) {
    header("Location: carrinho.php");
    exit;
}

if ($acao == "mais") {
    $_SESSION['carrinho'][$id]++;
} elseif ($acao == "menos") {
    $_SESSION['carrinho'][$id]--;
    if ($_SESSION['carrinho'][$id] <= 0) {
        unset($_SESSION['carrinho'][$id]);
    }
}

header("Location: carrinho.php");
exit;
