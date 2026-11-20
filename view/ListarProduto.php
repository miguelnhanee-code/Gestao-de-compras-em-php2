<?php
include_once __DIR__ . '/../controller/controllerProduto.php';
include_once __DIR__ . '/../controller/controllerFornecedor.php';
include_once __DIR__ . '/../model/Produto.php';

include_once __DIR__ . '/../controller/controllerLogin.php';

if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$perfil = $_SESSION['perfil'];
exigirPermissao('listar');

$produtos = listarProduto();
$fornecedores = listarFornecedor();

if (isset($_POST['remover']) && temPermissao('remover')) {
    remocaoProduto($_POST['id']);
    header('Location: ListarProduto.php');
    exit;
}

if (
    isset($_POST['guardar']) &&
    temPermissao('actualizar') &&
    !empty($_POST['id']) &&
    !empty($_POST['produto']) &&
    !empty($_POST['precoUnitario']) &&
    !empty($_POST['dataConfeccao']) &&
    !empty($_POST['dataValidade'])
) {
    $produto = encontraProduto($_POST['id']);

    if ($produto) {
        $produto->setProduto($_POST['produto']);
        $produto->setPrecoUnitario($_POST['precoUnitario']);
        $produto->setDataConfecao($_POST['dataConfeccao']);
        $produto->setDataValidade($_POST['dataValidade']);
        $produto->setStock($_POST['stock']);
        $produto->setUnidadeMedida($_POST['unidadeMedida']);
        $produto->setIdFornecedor($_POST['idFornecedor']);

        edicaoProduto($produto);
    }

    header('Location: ListarProduto.php#');
    exit;
}

$produtos = listarProduto();
$pesquisa = $_POST['pesquisaCampo'] ?? '';

if (isset($_POST['pesquisarBt']) && temPermissao('pesquisar')) {
    if (!empty($pesquisa)) {
        $produtos = pesquisarProduto($pesquisa);
    }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LISTAR PRODUTO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/tema-bootstrap.css" rel="stylesheet">
</head>

<body>

    <div class="menu-verde d-flex flex-column position-fixed top-0 start-0 vh-100 col-2 py-4 overflow-y-auto z-3 text-white bg-verde-escuro">
        <div class="d-flex align-items-center gap-2 px-3 pb-4">
            <img src="img/logo.png" alt="Logo" class="w-auto" height="40">
            <div class="fw-bold small lh-sm text-white">SISTEMA DE<br />GESTAO DE COMPRAS</div>
        </div>

        <nav class="nav flex-column flex-nowrap flex-grow-1">
            <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="Dashboard.php"><span></span>Inicio</a>

            <?php
            if (temPermissao('criar') || temPermissao('listar')) {

                if (temPermissao('criar')) {
                    $paginaContinente = 'cadastrarContinente.php';
                    $paginaPais = 'cadastrarPais.php';
                    $paginaProvincia = 'cadastrarProvincia.php';
                    $paginaDistrito = 'cadastrarDistrito.php';
                    $paginaPosto = 'cadastrarPostoAdministrativo.php';
                    $paginaLocalidade = 'cadastrarLocalidade.php';
                    $paginaBairro = 'cadastrarBairro.php';
                    $paginaProduto = 'CadastrarProduto.php';
                    $paginaFornecedor = 'cadastrarFornecedor.php';
                    $paginaCompra = 'CadastrarCompra.php';
                    $paginaCaixa = 'cadastrarCaixa.php';
                    $paginaCliente = 'cadastarCliente.php';
                } else {
                    $paginaContinente = 'listarContinente.php';
                    $paginaPais = 'listarPais.php';
                    $paginaProvincia = 'listarProvincias.php';
                    $paginaDistrito = 'listarDistrito.php';
                    $paginaPosto = 'listarPostoAdministrativo.php';
                    $paginaLocalidade = 'listarLocalidade.php';
                    $paginaBairro = 'listarBairro.php';
                    $paginaProduto = 'ListarProduto.php';
                    $paginaFornecedor = 'listarFornecedores.php';
                    $paginaCompra = 'ListarCompra.php';
                    $paginaCaixa = 'listarcaixa.php';
                    $paginaCliente = 'listarClientes.php';
                }
            ?>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaContinente ?>"><span></span>CONTINENTE</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaPais ?>"><span></span>PAÍS</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaProvincia ?>"><span></span>PROVÍNCIA</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaDistrito ?>"><span></span>DISTRITO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaPosto ?>"><span></span>POSTO ADMINISTRATIVO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaLocalidade ?>"><span></span>LOCALIDADE</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaBairro ?>"><span></span>BAIRRO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white active bg-primary text-white" href="<?= $paginaProduto ?>"><span></span>PRODUTO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaFornecedor ?>"><span></span>FORNECEDOR</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaCompra ?>"><span></span>COMPRA</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaCaixa ?>"><span></span>CAIXA</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaCliente ?>"><span></span>CLIENTE</a>

            <?php } ?>

            <?php if (temPermissao('gerir_utilizador')) { ?>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="cadastarUtilizadores.php"><span></span>UTILIZADORES</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="Perfil.php"><span></span>Configurar Perfil</a>
            <?php } ?>

            <?php if (temPermissao('gerir_log')) { ?>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="ListarLog.php"><span></span>Log</a>
            <?php } ?>
        </nav>

        <div class="m-3">
            <p class="mb-0">Olá, <?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?>!</p>
            <p class="mb-0">Perfil: <?= isset($_SESSION['perfil']) ? $_SESSION['perfil'] : ''; ?></p>
        </div>

        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="alterarSenha.php">Alterar Senha</a>
        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="logout.php">Log out</a>
    </div>

    <div class="col-10 offset-2 min-vh-100 d-flex flex-column px-5 pt-5 pb-5 bg-white bg-fundo">

        <div class="sticky-top bg-white bg-opacity-75 pt-1 mb-4">
            <div class="nav nav-underline border-bottom border-2 col-xl-10 mx-auto">
                <?php if (temPermissao('criar')) { ?>
                    <a href="CadastrarProduto.php" class="nav-link px-1 py-2 small text-secondary">CADASTRO DE PRODUTO</a>
                <?php } ?>

                <div class="nav-link px-1 py-2 small active fw-bold text-success">LISTA DE PRODUTO</div>
            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">

                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0"><strong>Lista de Produtos</strong></h1>
                </div>

                <?php if (temPermissao('pesquisar')) { ?>
                    <form method="post">
                        <div class="d-flex gap-3">
                            <div class="mb-3 col-4">
                                <input
                                    type="text"
                                    name="pesquisaCampo"
                                    class="form-control bg-white bg-opacity-75 py-2"
                                    placeholder="Pesquisar produto"
                                    value="<?= htmlspecialchars($pesquisa, ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="mb-3">
                                <button type="submit" name="pesquisarBt" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">
                                    Pesquisar
                                </button>
                            </div>
                        </div>
                    </form>
                <?php } ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover small mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white fw-normal">ID</th>
                                <th class="bg-primary text-white fw-normal">Nome do Produto</th>
                                <th class="bg-primary text-white fw-normal">Stock</th>
                                <th class="bg-primary text-white fw-normal">unidade Medida</th>
                                <th class="bg-primary text-white fw-normal">Data Confeccao</th>
                                <th class="bg-primary text-white fw-normal">Data Validade</th>
                                <th class="bg-primary text-white fw-normal">Preco unitario</th>
                                <th class="bg-primary text-white fw-normal">Fornecedor</th>
                                <th class="bg-primary text-white fw-normal">Acao</th>
                            </tr>
                        </thead>

                        <?php if (count($produtos) == 0) { ?>
                            <tr>
                                <td colspan="9">SEM NENHUM PRODUTO REGISTADO</td>
                            </tr>
                        <?php } else { ?>

                            <?php foreach ($produtos as $produto) { ?>
                                <tr>
                                    <td><?= $produto->getIdproduto() ?></td>
                                    <td><?= $produto->getProduto() ?></td>
                                    <td><?= $produto->getStock() ?></td>
                                    <td><?= $produto->getUnidadeMedida() ?></td>
                                    <td><?= $produto->getDataConfecao() ?></td>
                                    <td><?= $produto->getDataValidade() ?></td>
                                    <td><?= $produto->getPrecoUnitario() ?></td>
                                    <td><?= $produto->getIdFornecedor() ?></td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <?php
                                            if (temPermissao('actualizar') || temPermissao('remover')) {
                                            ?>

                                                <?php if (temPermissao('actualizar')) { ?>
                                                    <a href="#editar-<?= $produto->getIdproduto() ?>" data-bs-toggle="modal" class="btn btn-sm btn-atualizar fw-bold">
                                                        Editar
                                                    </a>
                                                <?php } ?>

                                                <?php if (temPermissao('remover')) { ?>
                                                    <a href="#remover-<?= $produto->getIdproduto() ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold">
                                                        Remover
                                                    </a>
                                                <?php } ?>

                                            <?php } ?>

                                            <form method="post">
                                                <input type="hidden" name="id" value="<?= $produto->getIdproduto() ?>">
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>

                        <?php } ?>

                    </table>

                    <?php foreach ($produtos as $produto) { ?>
                        <!-- MODAL EDITAR -->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="editar-<?= $produto->getIdproduto() ?>">
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Editar Produto</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $produto->getIdproduto() ?>">

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Nome do produto</strong></label>
                                        </div>
                                        <input type="text" name="produto" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getProduto() ?>">
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Unidade de Medida</strong></label>
                                            </div>
                                            <input type="text" name="unidadeMedida" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getUnidadeMedida() ?>" required>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Stock</strong></label>
                                            </div>
                                            <input type="number" step="any" name="stock" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getStock() ?>" required>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Data Confeccao</strong></label>
                                            </div>
                                            <input type="date" name="dataConfeccao" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getDataConfecao() ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Data Validade</strong></label>
                                            </div>
                                            <input type="date" name="dataValidade" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getDataValidade() ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Preco unitario</strong></label>
                                            </div>
                                            <input type="text" name="precoUnitario" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getPrecoUnitario() ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Fornecedor</strong></label>
                                        </div>

                                        <select name="idFornecedor" class="form-select bg-white bg-opacity-75 py-2">
                                            <option value="">Seleccione o fornecedor</option>

                                            <?php foreach ($fornecedores as $fornecedor) { ?>
                                                <option
                                                    value="<?= $fornecedor->getIdFornecedor() ?>"
                                                    <?= $fornecedor->getNomeFornecedor() == $produto->getIdFornecedor() ? 'selected' : '' ?>>
                                                    <?= $fornecedor->getNomeFornecedor() ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="guardar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Guardar</button>
                                    </div>
                                </form>
                            </div></div>
                        </div>
                        <!-- FIM DA MODAL EDITAR -->
                    <?php } ?>

                    <?php foreach ($produtos as $produto) { ?>
                        <!-- MODAL REMOVER -->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="remover-<?= $produto->getIdproduto() ?>">
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Remover Produto</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $produto->getIdproduto() ?>">

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Nome do produto</strong></label>
                                        </div>
                                        <input type="text" name="produto" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getProduto() ?>">
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Unidade de Medida</strong></label>
                                            </div>
                                            <input type="text" name="unidadeMedida" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getUnidadeMedida() ?>" required>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Stock</strong></label>
                                            </div>
                                            <input type="number" step="any" name="stock" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getStock() ?>" required>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Data Confeccao</strong></label>
                                            </div>
                                            <input type="date" name="dataConfeccao" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getDataConfecao() ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Data Validade</strong></label>
                                            </div>
                                            <input type="date" name="dataValidade" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getDataValidade() ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Preco unitario</strong></label>
                                            </div>
                                            <input type="text" name="precoUnitario" class="form-control bg-white bg-opacity-75 py-2" value="<?= $produto->getPrecoUnitario() ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Fornecedor</strong></label>
                                        </div>

                                        <select name="idFornecedor" class="form-select bg-white bg-opacity-75 py-2">
                                            <option value="">Seleccione o fornecedor</option>

                                            <?php foreach ($fornecedores as $fornecedor) { ?>
                                                <option
                                                    value="<?= $fornecedor->getIdFornecedor() ?>"
                                                    <?= $fornecedor->getNomeFornecedor() == $produto->getIdFornecedor() ? 'selected' : '' ?>>
                                                    <?= $fornecedor->getNomeFornecedor() ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="remover" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Remover</button>
                                    </div>
                                </form>
                            </div></div>
                        </div>
                        <!-- FIM DA MODAL REMOVER -->
                    <?php } ?>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../javaScript/validacao.js"></script>
</body>

</html>