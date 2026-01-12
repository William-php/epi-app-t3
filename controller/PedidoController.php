<?php
require_once __DIR__ . "/../repositories/PedidoDAO.php";
require_once __DIR__ . "/../repositories/ProdutoDAO.php";
require_once __DIR__ . "/../repositories/UsuarioDAO.php";
require_once __DIR__ . "/../model/Pedido.php";
require_once __DIR__ . "/../model/ProdutoPedido.php";
require_once __DIR__ . "/../utils/Conexao.php";
require_once __DIR__ . "/../utils/Util.php";

class PedidoController {
    private ?PedidoDAO $dao;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $con = Conexao::pegarConexao();
        $this->dao = new PedidoDAO($con);
    }

    public function inserirPedido(string $requisicao) {
        if ($requisicao === 'GET') {
            // carregar produtos
            $produtoDao = new ProdutoDAO();
            $resProdutos = $produtoDao->listarTodos();
            $_SESSION['listaProduto'] = Util::converterListaProduto($resProdutos);

            // carregar usuarios para seleção na view
            $usuarioDao = new UsuarioDAO();
            $resUsuarios = $usuarioDao->listarTodos();
            $_SESSION['listaUsuario'] = $resUsuarios;

            include "./view/pedido/cadastrarPedido.php";
            return;
        }

        if ($requisicao === 'POST') {
            $dataHora = $_POST['dataHora'] ?? date('Y-m-d H:i:s');
            if (strpos($dataHora, 'T') !== false) {
                $dataHora = str_replace('T', ' ', substr($dataHora, 0, 16));
            }
            $tipo = $_POST['tipo'] ?? '';
            $observacao = $_POST['observacao'] ?? '';
            $status = $_POST['status'] ?? 'PENDENTE';
            $matricula = trim($_POST['matricula'] ?? '');

            // buscar usuario por matrícula
            require_once __DIR__ . "/../model/Usuario.php";
            $usuario = null;
            if (!empty($matricula)) {
                $usuarioDao = new UsuarioDAO();
                $usuario = $usuarioDao->buscarPorMatricula($matricula);
                if (!$usuario) {
                    include "./view/error.php";
                    exit;
                }
            }

            $model = new Pedido(
                $dataHora,
                $status,
                $tipo,
                $usuario,
                $observacao,
                null,
                null
            );

            // coletar produtos do form
            $produtos = [];
            $ids = $_POST['productId'] ?? [];
            $quantidades = $_POST['quantidade'] ?? [];
            $obs = $_POST['observacaoProd'] ?? [];

            for ($i = 0; $i < count($ids); $i++) {
                $id = (int) $ids[$i];
                if ($id <= 0) continue;
                $produtos[] = [
                    'idProduto' => $id,
                    'quantidade' => (int) ($quantidades[$i] ?? 1),
                    'observacao' => $obs[$i] ?? ''
                ];
            }

            $res = $this->dao->inserirComProdutos($model, $produtos);

            if ($res) {
                header('Location: /code/epi-app-t3/pedido/lista');
                exit;
            } else {
                include "./view/error.php";
                exit;
            }
        }
    }

    public function listaTodosPedidos(string $requisicao) {
        if ($requisicao === 'GET') {
            $res = $this->dao->listarTodosComProdutos();
            $_SESSION['listaPedido'] = $res;
            include "./view/pedido/listaPedido.php";
        }
    }

    public function excluirPedidos(string $requisicao) {
        if ($requisicao === 'GET') {
            $id = isset($_GET['idPedido']) ? (int) $_GET['idPedido'] : 0;
            // simples delete por id
            $con = Conexao::pegarConexao();
            $sql = "DELETE FROM pedido WHERE id_pedido = :id";
            $stmt = $con->prepare($sql);
            $res = $stmt->execute([':id' => $id]);
            if ($res) {
                header('Location: /code/epi-app-t3/pedido/lista');
                exit;
            }
        }
    }
}
