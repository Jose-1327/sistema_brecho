<?php
session_start();

// Bloquear acesso se não estiver logado
if(!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<body>
<head>
    <meta charset="UTF-8">
    <title>Passadiante Brechó e Outlet</title>
    <link rel="stylesheet" href="visual/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div>
    <h2>Bem-vindo, <?= $_SESSION['usuario']; ?>!</h2>
    <p>Escolha uma opção abaixo:</p>

    <div class="button-grid">
        <a href="produtos.php" class="menu-btn">Produtos</a>
        <a href="clientes.php" class="menu-btn">Clientes</a>
        <a href="vendas.php" class="menu-btn">Vendas</a>
        <a href="relatorios.php" class="menu-btn">Relatórios</a>
        <a href="configuracoes.php" class="menu-btn">Configurações</a>
        <a href="logout.php" class="menu-btn sair">Sair</a>
    </div>
</div>

<footer>
  <p>&copy;Passadiante Brechó e Outlet. Todos os direitos reservados.</p>
  <nav>
    <a href="/politica-privacidade">Política de Privacidade</a> | 
    <a href="/termos-uso">Termos de Uso</a>
  </nav>
</footer>

</body>
</html>
