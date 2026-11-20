<?php
include_once(__DIR__ . "/../controller/clienteController.php");

include_once __DIR__ . '/../controller/controllerLogin.php';
if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$perfil = $_SESSION['perfil'];
exigirPermissao('listar');

$clientes = listarCliente();
$caixas = listarCaixas();

if (isset($_POST['remover']) && temPermissao('remover')) {
    global $conexao;
    remocaoCliente($_POST['id']);
    header('Location: listarClientes.php');
    exit;
}

if (isset($_POST['guardar']) && temPermissao('actualizar') && !empty($_POST['id']) && !empty($_POST['nome_cliente']) && !empty($_POST['apelido_cliente']) && !empty($_POST['idCaixa'])) {
    $cliente = encontraCliente($_POST['id']);
    if ($cliente) {
        $cliente->setNomecliente($_POST['nome_cliente']);
        $cliente->setApelidoCliente($_POST['apelido_cliente']);
        $cliente->setIdCaixa($_POST['idCaixa']);
        edicaoCliente($cliente);
    }
    header('Location: listarClientes.php#');
    exit;
}

$clientes = listarCliente();
$pesquisa = $_POST['pesquisaCampo'] ?? '';

if (temPermissao('pesquisar') && isset($_POST['pesquisarBt'])) {
    if (!empty($pesquisa)) {
        $clientes = pesquisarCliente($pesquisa);
    }
}

?>



<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>LISTAR CLIENTES</title>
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
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaProduto ?>"><span></span>PRODUTO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaFornecedor ?>"><span></span>FORNECEDOR</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaCompra ?>"><span></span>COMPRA</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaCaixa ?>"><span></span>CAIXA</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white active bg-primary text-white" href="<?= $paginaCliente ?>"><span></span>CLIENTE</a>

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
                <?php if (temPermissao('criar')) { ?><a href="../view/cadastarCliente.php" class="nav-link px-1 py-2 small text-secondary">CADASTRO DE CLIENTES</a><?php } ?>
                <div class="nav-link px-1 py-2 small active fw-bold text-success">LISTA DE CLIENTES</div>
            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">

                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0"><strong>Lista de Clientes</strong></h1>
                </div>

                <?php if (temPermissao('pesquisar')) { ?>
                    <form method="post">
                        <div class="d-flex gap-3">
                            <div class="mb-3 col-4">
                                <input type="text" name="pesquisaCampo" class="form-control bg-white bg-opacity-75 py-2" placeholder="Pesquisar " value="<?= htmlspecialchars($pesquisa) ?>">
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="pesquisarBt" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Pesquisar</button>
                            </div>
                        </div>
                    </form>
                <?php } ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover small mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white fw-normal">ID</th>
                                <th class="bg-primary text-white fw-normal">Nome do Cliente</th>
                                <th class="bg-primary text-white fw-normal">Apelido do Cliente</th>
                                <th class="bg-primary text-white fw-normal">Nome do Caixa</th>
                                <th class="bg-primary text-white fw-normal">Acao</th>
                            </tr>
                        </thead>

                        <?php if (count($clientes) == 0) { ?>
                            <tr>
                                <td>SEM NENHUM CAIXA REGISTADO</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($clientes as $cliente) { ?>

                                <tr>
                                    <td><?= $cliente->getIdCliente() ?></td>
                                    <td><?= $cliente->getNomeCliente() ?></td>
                                    <td><?= $cliente->getApelidoCliente() ?></td>
                                    <td><?= $cliente->getNomeCaixa() ?></td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <?php if (temPermissao('actualizar') || temPermissao('remover')) { ?>
                                                <?php if (temPermissao('actualizar')) {
                                                    $idCliente = $cliente->getIdCliente(); ?>
                                                    <a href="#editar-<?= $idCliente ?>" data-bs-toggle="modal" class="btn btn-sm btn-atualizar fw-bold"> Editar </a> <?php } ?>
                                                <?php
                                                if (temPermissao('remover')) {
                                                    $idCliente = $cliente->getIdCliente();  ?>
                                                    <a href="#remover-<?= $idCliente ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold"> REMOVER </a>
                                                <?php } ?>
                                            <?php } ?>
                                            <form method="post">
                                                <input type="hidden" name="id" value="<?= $cliente->getIdCliente() ?>">
                                                <!-- <button type="submit" class="btn btn-sm btn-remover fw-bold" name="remover"> Remover </button> -->

                                            </form>
                                        </div>
                                    </td>
                                </tr>
                        <?php }
                        } ?>

                    </table>

                    <?php foreach ($clientes as $cliente) {   ?>
                        <!-- MODAL EDITAR-->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="editar-<?= $cliente->getIdCliente() ?>">
                            <!-- -->
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Editar Cliente</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $cliente->getIdCliente() ?>">

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Nome do cliente</strong></label>
                                        </div>
                                        <input type="text" name="nome_cliente" class="form-control bg-white bg-opacity-75 py-2" value="<?= $cliente->getNomeCliente() ?>">
                                    </div>

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Apelido do Cliente</strong></label>
                                        </div>
                                        <input type="text" name="apelido_cliente" class="form-control bg-white bg-opacity-75 py-2" value="<?= $cliente->getApelidoCliente() ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small mb-0"> <strong>Nome do caixa</strong></label>

                                        <select name="idCaixa" class="form-select bg-white bg-opacity-75 py-2">
                                            <option value=""> Selecione um caixa</option>

                                            <?php foreach ($caixas as $caixa) { ?>

                                                <option value="<?= $caixa['idCaixa'] ?>"
                                                    <?= $caixa['idCaixa'] == $cliente->getIdCaixa() ? 'selected' : '' ?>>
                                                    <?= $caixa['nomeCaixa'] ?>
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
                        <!-- fim da modal -->
                    <?php } ?>

                    <?php foreach ($clientes as $cliente) {   ?>
                        <!-- MODAL REMOVER-->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="remover-<?= $cliente->getIdCliente() ?>">
                            <!-- -->
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">RENOVER Cliente</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $cliente->getIdCliente() ?>">

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Nome do cliente</strong></label>
                                        </div>
                                        <input type="text" name="nome_cliente" class="form-control bg-white bg-opacity-75 py-2" value="<?= $cliente->getNomeCliente() ?>">
                                    </div>

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Apelido do Cliente</strong></label>
                                        </div>
                                        <input type="text" name="apelido_cliente" class="form-control bg-white bg-opacity-75 py-2" value="<?= $cliente->getApelidoCliente() ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small mb-0"> <strong>Nome do caixa</strong></label>

                                        <select name="idCaixa" class="form-select bg-white bg-opacity-75 py-2">
                                            <option value=""> Selecione um caixa</option>

                                            <?php foreach ($caixas as $caixa) { ?>

                                                <option value="<?= $caixa['idCaixa'] ?>"
                                                    <?= $caixa['idCaixa'] == $cliente->getIdCaixa() ? 'selected' : '' ?>>
                                                    <?= $caixa['nomeCaixa'] ?>
                                                </option>

                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="remover" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">REMOVER</button>
                                    </div>
                                </form>
                            </div></div>
                        </div>
                        <!-- fim da modal -->
                    <?php } ?>



                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Inclusão do jQuery e validações -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../javaScript/validacao.js"></script>

</body>

</html>