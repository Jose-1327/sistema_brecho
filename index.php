<?php
session_start();
if(isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    // Exemplo simples de login
    if($usuario == "admin" && $senha == "1234") {
        $_SESSION['usuario'] = $usuario;
        header("Location: home.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Passadiante Brechó e Outlet</title>
    <link rel="stylesheet" href="visual/css/style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <h1>Passadiante<br><span>Brechó e Outlet</span></h1>

            <?php if(isset($erro)) echo "<p class='erro'>$erro</p>"; ?>

            <form method="POST">
                <div class="input-group">
                    <input type="text" name="usuario" placeholder="Usuário" required>
                </div>
                <div class="input-group">
                    <input type="password" name="senha" placeholder="Senha" required>
                </div>
                <button type="submit" name="login">Entrar</button>
            </form>
        </div>
    </div>
</body>
</html>
