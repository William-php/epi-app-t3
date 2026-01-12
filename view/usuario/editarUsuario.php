<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuarios = [];
$usuarioAtual = null;
if (isset($_SESSION['listaUsuario'])) {
    $usuarios = $_SESSION['listaUsuario'];

    if (isset($_GET['idUsuario'])) {
        foreach ($usuarios as $u) {
            if ($u->getId() == $_GET['idUsuario']) {
                $usuarioAtual = $u;
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>
    <h1>Editar Usuário</h1>

    <?php if ($usuarioAtual): ?>
        <?php
            $setores = [];
            if (isset($_SESSION['listaSetor'])) {
                $setores = $_SESSION['listaSetor'];
            }
            $usuarioSetorId = null;
            if ($usuarioAtual->getSetor() !== null) {
                $usuarioSetorId = $usuarioAtual->getSetor()->getId();
            }
        ?>

        <form action="/code/epi-app-t3/usuario/edita" method="POST">
            <input type="hidden" name="idUsuario" value="<?php echo $usuarioAtual->getId(); ?>">

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo $usuarioAtual->getNome(); ?>" required><br><br>

            <label for="sobrenome">Sobrenome:</label>
            <input type="text" id="sobrenome" name="sobrenome" value="<?php echo $usuarioAtual->getSobrenome(); ?>" required><br><br>

            <label for="matricula">Matrícula:</label>
            <input type="text" id="matricula" name="matricula" value="<?php echo $usuarioAtual->getMatricula(); ?>"><br><br>

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?php echo $usuarioAtual->getTelefone(); ?>"><br><br>

            <label for="cargo">Cargo:</label>
            <input type="text" id="cargo" name="cargo" value="<?php echo $usuarioAtual->getCargo(); ?>"><br><br>

            <label for="dataAdmissao">Data de Admissão:</label>
            <input type="date" id="dataAdmissao" name="dataAdmissao" value="<?php echo $usuarioAtual->getDataAdmissao(); ?>"><br><br>

            <label for="dataDemissao">Data de Demissão:</label>
            <input type="date" id="dataDemissao" name="dataDemissao" value="<?php echo $usuarioAtual->getDataDemissao() ?? ''; ?>"><br><br>

            <label for="cpf">CPF:</label>
            <input type="text" id="cpf" name="cpf" value="<?php echo $usuarioAtual->getCpf(); ?>"><br><br>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" value="<?php echo $usuarioAtual->getSenha(); ?>"><br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $usuarioAtual->getEmail(); ?>"><br><br>

            <label for="setor">Setor:</label>
            <?php if (!empty($setores)): ?>
                <select id="setor" name="setor">
                    <?php foreach ($setores as $setor): ?>
                        <option value="<?php echo $setor->getId(); ?>" <?php echo ($usuarioSetorId !== null && $usuarioSetorId == $setor->getId()) ? 'selected' : ''; ?>><?php echo $setor->getNome(); ?></option>
                    <?php endforeach; ?>
                </select>
                <br><br>
            <?php else: ?>
                <p>Não há setores cadastrados</p>
            <?php endif; ?>

            <button type="submit">Atualizar</button>
        </form>
    <?php else: ?>
        <p>Erro: usuário não encontrado.</p>
    <?php endif; ?>

    <a href="/code/epi-app-t3/usuario/lista">Voltar para a lista</a>
</body>
</html>
