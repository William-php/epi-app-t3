<?php
    $setores = [];
    if (isset($_SESSION["listaSetor"])) {
        $setores = $_SESSION["listaSetor"];
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
</head>
<body>
    <h1>Cadastro de Usuário</h1>
    <form action="/code/epi-app-t3/usuario/cadastro" method="POST">

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="sobrenome">Sobrenome:</label>
        <input type="text" id="sobrenome" name="sobrenome" required><br><br>

        <label for="matricula">Matrícula:</label>
        <input type="text" id="matricula" name="matricula"><br><br>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone"><br><br>

        <label for="cargo">Cargo:</label>
        <input type="text" id="cargo" name="cargo"><br><br>

        <label for="dataAdmissao">Data de Admissão:</label>
        <input type="date" id="dataAdmissao" name="dataAdmissao"><br><br>

        <label for="dataDemissao">Data de Demissão:</label>
        <input type="date" id="dataDemissao" name="dataDemissao"><br><br>

        <label for="cpf">CPF:</label>
        <input type="text" id="cpf" name="cpf"><br><br>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email"><br><br>

        <label for="setor">Setor:</label>
        <?php if (!empty($setores)): ?>
            <select id="setor" name="setor">
                    <?php foreach ($setores as $setor): ?>
                        <option value="<?php echo $setor->getId();?>"><?php echo $setor->getNome();?></option>
                    <?php endforeach; ?>
                </select>
                <br><br>
        <?php else:?>
            <p>Não há setores cadastrados</p>
        <?php endif;?>
        

        <button type="submit">Salvar</button>
    </form>

    <a href="/code/epi-app-t3/">Inicio</a>
</body>
</html>
