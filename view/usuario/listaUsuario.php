<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuarios = [];
if (isset($_SESSION['listaUsuario'])) {
    $usuarios = $_SESSION['listaUsuario'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de Usuários</title>
</head>
<body>
    <h2>Lista de Usuários</h2>

    <?php if (empty($usuarios)): ?>
        <p>Nenhum usuário cadastrado.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Sobrenome</th>
                    <th>Email</th>
                    <th>Setor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u->getId()); ?></td>
                        <td><?php echo htmlspecialchars($u->getNome()); ?></td>
                        <td><?php echo htmlspecialchars($u->getSobrenome()); ?></td>
                        <td><?php echo htmlspecialchars($u->getEmail()); ?></td>
                        <td><?php echo htmlspecialchars($u->getSetor()->getNome()); ?></td>
                        <td><a href="/code/epi-app-t3/usuario/edita?idUsuario=<?php echo $u->getId(); ?>">editar</a>
                        <a href="/code/epi-app-t3/usuario/exclui?idUsuario=<?php echo $u->getId(); ?>">excluir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
