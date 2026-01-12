<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <?php if (isset($_SESSION['loginError'])): ?>
        <p style="color:red"><?php echo htmlspecialchars($_SESSION['loginError']); unset($_SESSION['loginError']); ?></p>
    <?php endif; ?>

    <form action="/code/epi-app-t3/login" method="POST">
        <label for="matricula">Matrícula:</label>
        <input type="text" id="matricula" name="matricula" required placeholder="Ex: MAT12345"><br><br>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>

    <p><a href="/code/epi-app-t3/">Voltar</a></p>
</body>
</html>
