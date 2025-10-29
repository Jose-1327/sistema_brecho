<?php
session_start();
?>

<header>
    <div class="logo">
        <h1>Passadiante Brechó e Outlet</h1>
    </div>
    <nav>
        <a href="index.php">Home</a>
        <a href="home.php">Produtos</a>
        <?php if(isset($_SESSION['usuario'])): ?>
            <a href="logout.php">Sair (<?= $_SESSION['usuario']; ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>
