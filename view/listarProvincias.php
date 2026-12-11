<?php
include_once(__DIR__ . "/../controller/controllerProvincia.php");
include_once(__DIR__ . "/../controller/controllerPais.php");
include_once(__DIR__ . '/../controller/controllerLogin.php');

if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$perfil = $_SESSION['perfil'];
exigirPermissao('listar');

$provincias = listarProvincia();
$paises = listarPais();

/* REMOVER PROVÍNCIA */
if (isset($_POST['remover']) && temPermissao('remover')) {
    remocaoProvincia($_POST['id']);
    header('Location: listarProvincias.php');
    exit;
}

/* EDITAR PROVÍNCIA */
if (
    isset($_POST['guardar']) &&
    temPermissao('actualizar') &&
    !empty($_POST['id']) &&
    !empty($_POST['nome_provincia']) &&
    !empty($_POST['idPais'])
) {
    $provincia = encontraProvincia($_POST['id']);

    if ($provincia) {
        $provincia->setNomeProvincia($_POST['nome_provincia']);
        $provincia->setIdPais($_POST['idPais']);

        edicaoProvincia($provincia);
    }

    header('Location: listarProvincias.php');
    exit;
}

/* PESQUISAR PROVÍNCIA */
$pesquisa = $_POST['pesquisaCampo'] ?? '';

if (isset($_POST['pesquisarBt']) && temPermissao('pesquisar')) {
    if (!empty($pesquisa)) {
        $provincias = pesquisarProvincia($pesquisa);
    }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LISTAR PROVÍNCIAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/tema-bootstrap.css" rel="stylesheet">
</head>

<body>

    <div class="menu-verde d-flex flex-column position-fixed top-0 start-0 vh-100 col-2 py-4 overflow-y-auto z-3 text-white bg-verde-escuro">
        <div class="d-flex align-items-center gap-2 px-3 pb-4">
            <img src="img/logo.png" alt="Logo" class="w-auto" height="40">
            <div class="fw-bold small lh-sm text-white">
                SISTEMA DE<br />GESTAO DE COMPRAS
            </div>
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
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white active bg-primary text-white" href="<?= $paginaProvincia ?>"><span></span>PROVÍNCIA</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaDistrito ?>"><span></span>DISTRITO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaPosto ?>"><span></span>POSTO ADMINISTRATIVO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaLocalidade ?>"><span></span>LOCALIDADE</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaBairro ?>"><span></span>BAIRRO</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaProduto ?>"><span></span>PRODUTO</a>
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
            <p class="mb-0">
                Olá, <?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?>!
            </p>
            <p class="mb-0">
                Perfil: <?= isset($_SESSION['perfil']) ? $_SESSION['perfil'] : ''; ?>
            </p>
        </div>

        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="alterarSenha.php">Alterar Senha</a>
        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="logout.php">Log out</a>
    </div>
    <div class="col-10 offset-2 min-vh-100 d-flex flex-column px-5 pt-5 pb-5 bg-white bg-fundo">
        <div class="sticky-top bg-white bg-opacity-75 pt-1 mb-4">
            <div class="nav nav-underline border-bottom border-2 col-xl-10 mx-auto">

                <?php if (temPermissao('criar')) { ?>
                    <a href="cadastrarProvincia.php" class="nav-link px-1 py-2 small text-secondary">
                        CADASTRO DE PROVÍNCIAS
                    </a>
                <?php } ?>

                <div class="nav-link px-1 py-2 small active fw-bold text-success">
                    LISTA DE PROVÍNCIAS
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">

                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0">
                        <strong>Lista de Províncias</strong>
                    </h1>
                </div>

                <?php if (temPermissao('pesquisar')) { ?>
                    <form method="post" action="listarProvincias.php">
                        <div class="d-flex gap-3">
                            <div class="mb-3 col-4">
                                <input type="text" name="pesquisaCampo" class="form-control bg-white bg-opacity-75 py-2" placeholder="Pesquisar província" value="">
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
                                <th class="bg-primary text-white fw-normal">Nome da Província</th>
                                <th class="bg-primary text-white fw-normal">Nome do País</th>
                                <th class="bg-primary text-white fw-normal">Ação</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($provincias) == 0) { ?>

                                <tr>
                                    <td colspan="4">
                                        SEM NENHUMA PROVÍNCIA REGISTADA
                                    </td>
                                </tr>

                            <?php } else { ?>

                                <?php foreach ($provincias as $provincia) { ?>

                                    <tr>
                                        <td> <?= $provincia->getIdProvincia() ?></td>
                                        <td><?= $provincia->getNomeProvincia() ?></td>
                                        <td> <?= $provincia->getNomePais() ?> </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <?php if (temPermissao('actualizar')) { ?>
                                                    <a href="#editar-<?= $provincia->getIdProvincia() ?>" data-bs-toggle="modal" class="btn btn-sm btn-atualizar fw-bold"> Editar
                                                    </a>
                                                <?php } ?>

                                                <?php if (temPermissao('remover')) { ?>
                                                    <a href="#remover-<?= $provincia->getIdProvincia() ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold">REMOVER
                                                    </a>
                                                <?php } ?>

                                            </div>
                                        </td>
                                    </tr>

                                <?php } ?>

                            <?php } ?>

                        </tbody>
                    </table>

                    <?php foreach ($provincias as $provincia) { ?>

                        <!-- MODAL EDITAR -->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="editar-<?= $provincia->getIdProvincia() ?>">
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">

                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Editar Província</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $provincia->getIdProvincia() ?>">
                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0">
                                                <strong>Nome da província</strong>
                                            </label>
                                        </div>
                                        <input type="text" name="nome_provincia" class="form-control bg-white bg-opacity-75 py-2" value="<?= $provincia->getNomeProvincia() ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small mb-0">
                                            <strong>Nome do país</strong>
                                        </label>
                                        <select name="idPais" class="form-select bg-white bg-opacity-75 py-2" required>
                                            <option value="">Selecione um país </option>

                                            <?php foreach ($paises as $pais) { ?>
                                                <option value="<?= $pais->getIdPais() ?>" <?= $pais->getIdPais() == $provincia->getIdPais() ?
                                                                                                'selected' : '' ?>> <?= $pais->getNomePais() ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="guardar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap"> Guardar </button>
                                    </div>
                                </form>

                            </div></div>
                        </div>
                        <!-- FIM MODAL EDITAR -->

                    <?php } ?>

                    <?php foreach ($provincias as $provincia) { ?>

                        <!-- MODAL REMOVER -->
                        <div
                            class="modal fade"
                            id="remover-<?= $provincia->getIdProvincia() ?>">
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">

                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Remover Província</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $provincia->getIdProvincia() ?>">
                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0">
                                                <strong>Remocao da província</strong>
                                            </label>
                                        </div>
                                        <p>Tem certeza que deseja remover: <strong><?= $provincia->getNomeProvincia() ?></strong></p>
                                        <!-- <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $provincia->getNomeProvincia() ?>" readonly> -->
                                    </div>

                                    <!-- <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0">
                                                <strong>Nome do país</strong>
                                            </label>
                                        </div>

                                        <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $provincia->getNomePais() ?>" readonly>
                                    </div> -->
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="remover" class="btn btn-botao fw-bold px-4 py-2 text-nowrap"> REMOVER</button>
                                    </div>

                                </form>

                            </div></div>
                        </div>
                        <!-- FIM MODAL REMOVER -->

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