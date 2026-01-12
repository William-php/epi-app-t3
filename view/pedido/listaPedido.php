<?php
$pedidos = [];

if (isset($_SESSION['listaPedido'])) {
    $pedidos = $_SESSION['listaPedido'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de Pedidos</title>
</head>
<body>
    <h2>Lista de Pedidos</h2>

    <?php if (empty($pedidos)): ?>
        <p>Nenhum pedido cadastrado.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data Hora</th>
                    <th>Usuário</th>
                    <th>Status</th>
                    <th>Tipo</th>
                    <th>Observação</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pedido->getId()); ?></td>
                        <td><?php echo htmlspecialchars($pedido->getDataHora()); ?></td>
                        <td><?php echo htmlspecialchars($pedido->getUsuario() ? ($pedido->getUsuario()->getNome() . ' ' . $pedido->getUsuario()->getSobrenome()) : '-'); ?></td>
                        <td><?php echo htmlspecialchars($pedido->getStatus()); ?></td>
                        <td><?php echo htmlspecialchars($pedido->getTipo()); ?></td>
                        <td><?php echo htmlspecialchars($pedido->getObservacao() ?? ''); ?></td>
                        <td>
                            <?php if ($pedido->getStatus() === 'PENDENTE'): ?>
                                <a href="/code/epi-app-t3/saida/autorizar?idPedido=<?php echo $pedido->getId(); ?>">Autorizar</a>
                            <?php endif; ?>
                            <a href="/code/epi-app-t3/pedido/exclui?idPedido=<?php echo $pedido->getId(); ?>">Excluir</a>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7">
                            <?php $itens = method_exists($pedido, 'getItens') ? $pedido->getItens() : []; ?>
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