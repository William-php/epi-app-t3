<?php
$produtos = [];
if (isset($_SESSION['listaProduto'])) {    
    $produtos = $_SESSION['listaProduto'];
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de Produtos</title>
</head>
<body>
    <h2>Lista de Produtos</h2>

    <?php if (empty($produtos)): ?>
        <p>Nenhum produto cadastrado.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Marca</th>
                    <th>Validade</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produto->getId()); ?></td>
                        <td><?php echo htmlspecialchars($produto->getNome()); ?></td>
                        <td><?php echo htmlspecialchars($produto->getTipo()); ?></td>
                        <td><?php echo htmlspecialchars($produto->getMarca()); ?></td>
                        <td><?php echo htmlspecialchars($produto->getValidade() ?? ''); ?></td>
                        <td><a href="/code/epi-app-t3/produto/edita?idProduto=<?php echo $produto->getId(); ?>">editar</a></td>
                        <td><a href="/code/epi-app-t3/produto/exclui?idProduto=<?php echo $produto->getId(); ?>">excluir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="/code/epi-app-t3/">Início</a>
</body>
</html>