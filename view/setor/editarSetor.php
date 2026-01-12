<?php    
    $setores;
    $setorAtual;
    
    if (isset($_SESSION["listaSetor"])) {
        $setores = $_SESSION["listaSetor"];

        if (isset($_GET["idSetor"])) {            
            foreach ($setores as $setor) {                                
                if ($setor->getId() == $_GET["idSetor"]) {
                    $setorAtual = $setor;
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
    <title>Editar Setor</title>
</head>
<body>
    <h1>Editar Setor</h1>

    <?php if ($setorAtual): ?>
        <form action="/code/epi-app-t3/setor/edita" method="POST">
            <input type="hidden" name="idSetor" value="<?php echo $setorAtual->getId(); ?>">

            <label for="nomeSetor">Nome do Setor:</label>
            <input type="text" id="nomeSetor" name="nomeSetor" value="<?php echo $setorAtual->getNome(); ?>" required><br><br>

            <button type="submit">Atualizar</button>
        </form>    
    <?php else: ?>
        <p>Erro</p>
    <?php endif;?>
    <a href="/code/epi-app-t3/setor/lista">Voltar para a lista</a>
</body>
</html>
