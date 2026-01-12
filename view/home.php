<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bem-vindo!!</h1>
    <?php if (isset($_SESSION['usuarioLogado'])): ?>
        <?php $u = $_SESSION['usuarioLogado']; ?>
        <p>Logado como: <?php echo htmlspecialchars($u->getNome() . ' ' . $u->getSobrenome()); ?> - <a href="/code/epi-app-t3/logout">Sair</a></p>
    <?php else: ?>
        <p><a href="/code/epi-app-t3/login">Entrar</a></p>
    <?php endif; ?>
    <a href="/code/epi-app-t3/setor/cadastro">Cadastrar Setor</a>
    <a href="/code/epi-app-t3/setor/lista">Lista de Setor</a>
    <a href="/code/epi-app-t3/usuario/cadastro">Cadastrar Usuario</a>
    <a href="/code/epi-app-t3/usuario/lista">Lista Usuario</a>
    <a href="/code/epi-app-t3/produto/cadastro">Cadastrar Produto</a>
    <a href="/code/epi-app-t3/produto/lista">Lista Produto</a>
    <a href="/code/epi-app-t3/entrada/cadastro">Cadastrar Entrada</a>
    <a href="/code/epi-app-t3/entrada/lista">Lista Entrada</a>
    <a href="/code/epi-app-t3/pedido/cadastro">Fazer Pedido</a>
    <a href="/code/epi-app-t3/pedido/lista">Lista Pedido</a>
    <a href="/code/epi-app-t3/estoque/lista">Estoque</a>
    <a href="/code/epi-app-t3/saida/cadastro">Cadastra Saída</a>
</body>
</html>