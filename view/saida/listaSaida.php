<?php
$saidas = [];
if (isset($_SESSION['listaSaida'])) {
    $saidas = $_SESSION['listaSaida'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de Saidas</title>
</head>
<body>
    <h2>Lista de Saidas</h2>

    <?php if (empty($saidas)): ?>
        <p>Nenhuma saida cadastrada.</p>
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
                <?php foreach ($saidas as $saida): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($saida->getId()); ?></td>
                        <td><?php echo htmlspecialchars($saida->getDataHora()); ?></td>
                        <td><?php echo htmlspecialchars($saida->getTipo()); ?></td>
                        <td><?php echo htmlspecialchars($saida->getObservacao()); ?></td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <?php $itens = $saida->getItens(); ?>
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