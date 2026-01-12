<?php
$estoques = [];
if (isset($_SESSION['listaEstoque'])) {
    $estoques = $_SESSION['listaEstoque'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de Estoque</title>
</head>
<body>
    <h2>Lista de Estoque</h2>

    <?php if (empty($estoques)): ?>
        <p>Nenhum registro em estoque.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Data Entrada</th>
                    <th>Data Saída</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estoques as $estoque): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($estoque->getId()); ?></td>
                        <td><?php echo htmlspecialchars($estoque->getProdutoId()->getNome()); ?></td>
                        <td><?php echo htmlspecialchars($estoque->getQuantidade()); ?></td>
                        <td><?php echo htmlspecialchars($estoque->getDataEntrada()); ?></td>
                        <td><?php echo htmlspecialchars($estoque->getDataSaida() ?? ''); ?></td>
                        <td><a href="/code/epi-app-t3/estoque/edita?idEstoque=<?php echo $estoque->getId(); ?>">editar</a></td>
                        <td><a href="/code/epi-app-t3/estoque/exclui?idEstoque=<?php echo $estoque->getId(); ?>">excluir</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="/code/epi-app-t3/">Início</a>
</body>
</html>