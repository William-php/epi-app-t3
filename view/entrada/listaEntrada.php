<?php
$entradas = [];
if (isset($_SESSION['listaEntrada'])) {
    $entradas = $_SESSION['listaEntrada'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de Entradas</title>
</head>
<body>
    <h2>Lista de Entradas</h2>

    <?php if (empty($entradas)): ?>
        <p>Nenhuma entrada cadastrada.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data Hora</th>
                    <th>Tipo</th>
                    <th>Observação</th>                    
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entradas as $entrada): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($entrada->getId()); ?></td>
                        <td><?php echo htmlspecialchars($entrada->getDataHora()); ?></td>
                        <td><?php echo htmlspecialchars($entrada->getTipo()); ?></td>
                        <td><?php echo htmlspecialchars($entrada->getObservacao()); ?></td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <?php $itens = $entrada->getItens(); ?>
                            <?php if (!empty($itens)): ?>
                                <table border="1" style="margin:8px 0; width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Produto</th>
                                            <th>Quantidade</th>
                                            <th>Observação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($itens as $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item->getProduto()->getNome()); ?></td>
                                                <td><?php echo htmlspecialchars($item->getQuantidade()); ?></td>
                                                <td><?php echo htmlspecialchars($item->getObservacao()); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <em>Sem produtos associados</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="/code/epi-app-t3/">Início</a>
</body>
</html>