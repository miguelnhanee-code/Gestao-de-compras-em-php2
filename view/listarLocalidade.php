<?php
include_once __DIR__ . '/../controller/localidadeController.php';
include_once __DIR__ . '/../controller/postoAdministrativoController.php';
include_once __DIR__ . '/../controller/controllerFornecedor.php';

include_once __DIR__ . '/../controller/controllerLogin.php';
if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$perfil = $_SESSION['perfil'];
exigirPermissao('listar');

$localidades = listarLocalidade();
$continentes = listarContinentesFornecedor();
$paises = listarPaisesFornecedor();
$provincias = listarProvinciasFornecedor();
$distritos = listarDistritosFornecedor();
$postosAdministrativos = listarPostosFornecedor();

if (isset($_POST['remover']) && temPermissao('remover')) {
    remocaoLocalidade($_POST['id']);
    header('Location: listarLocalidade.php#');
    exit;
}

if (
    isset($_POST['guardar']) && temPermissao('actualizar') && !empty($_POST['id']) &&
    !empty($_POST['atualizarLocalidade']) && !empty($_POST['idPostoAdministrativo'])
) {
    $localidade = encontraLocalidade($_POST['id']);

    if ($localidade) {
        $localidade->setNomeLocalidade($_POST['atualizarLocalidade']);
        $localidade->setIdPostoAdministrativo($_POST['idPostoAdministrativo']);
        edicaoLocalidade($localidade);
    }
    header('Location: listarLocalidade.php#');
    exit;
}

$localidades = listarLocalidade();
$pesquisa = temPermissao('pesquisar') ? ($_POST['pesquisaCampo'] ?? '') : '';
if (isset($_POST['pesquisarBt']) && temPermissao('pesquisar')) {
    $localidades = pesquisarLocalidade($pesquisa);
}

?>

<!DOCTYPE html>
<html lang='pt'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>LISTAR LOCALIDADES</title>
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
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white active bg-primary text-white" href="<?= $paginaLocalidade ?>"><span></span>LOCALIDADE</a>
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
            <p class="mb-0">Olá, <?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?>!</p>
            <p class="mb-0">Perfil: <?= isset($_SESSION['perfil']) ? $_SESSION['perfil'] : ''; ?></p>
        </div>
        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="alterarSenha.php">Alterar Senha</a>
        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="logout.php">Log out</a>
    </div>

    <div class="col-10 offset-2 min-vh-100 d-flex flex-column px-5 pt-5 pb-5 bg-white bg-fundo">

        <div class="sticky-top bg-white bg-opacity-75 pt-1 mb-4">
            <div class="nav nav-underline border-bottom border-2 col-xl-10 mx-auto">
                <?php if (temPermissao('criar')) { ?><a href="cadastrarLocalidade.php" class="nav-link px-1 py-2 small text-secondary">CADASTRO DE LOCALIDADES</a><?php } ?>
                <div class="nav-link px-1 py-2 small active fw-bold text-success">LISTA DE LOCALIDADES</div>
            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">

                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0"><strong>Lista de localidades</strong></h1>
                </div>

                <?php if (temPermissao('pesquisar')) { ?>
                    <form method="post">
                        <div class="d-flex gap-3">
                            <div class="mb-3 col-4">
                                <input type="text" name="pesquisaCampo" class="form-control bg-white bg-opacity-75 py-2" placeholder="Pesquisar localidade" value="<?= htmlspecialchars($pesquisa) ?>">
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
                                <th class="bg-primary text-white fw-normal">Nome da localidade</th>
                                <th class="bg-primary text-white fw-normal">Posto Administrativo</th>
                                <th class="bg-primary text-white fw-normal">Acoes</th>
                            </tr>
                        </thead>

                        <?php if (count($localidades) == 0) { ?>
                            <tr>
                                <td colspan="4">SEM NENHUMA LOCALIDADE REGISTADA</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($localidades as $localidade) { ?>

                                <tr>
                                    <td><?= $localidade->getIdLocalidade() ?></td>
                                    <td><?= htmlspecialchars($localidade->getNomeLocalidade()) ?></td>
                                    <td><?= $localidade->getPostoAdministrativo() ?></td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <?php
                                            if (temPermissao('actualizar') || temPermissao('remover')) { ?>

                                                <?php
                                                if (temPermissao('actualizar')) {
                                                ?>
                                                    <a href="#editar-<?= $localidade->getIdLocalidade() ?>" data-bs-toggle="modal" class="btn btn-sm btn-atualizar fw-bold">
                                                        Editar
                                                    </a>
                                                <?php } ?>

                                                <?php
                                                if (temPermissao('remover')) {
                                                ?>
                                                    <a href="#remover-<?= $localidade->getIdLocalidade() ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold">
                                                        Remover
                                                    </a>
                                                <?php } ?>

                                            <?php } ?>

                                        </div>
                                    </td>
                                </tr>
                        <?php }
                        } ?>

                    </table>

                    <?php foreach ($localidades as $localidade) { ?>
                        <?php
                        // valores escolhidos no modal (POST do próprio modal ou valores actuais da localidade)
                        $idContinente = $idPais = $idProvincia = $idDistrito = '';
                        $idPostoAdministrativoSelecionado = $localidade->getIdPostoAdministrativo();

                        if (isset($_POST['filtrar']) && ($_POST['id'] ?? '') == $localidade->getIdLocalidade()) {
                            $idContinente = $_POST['idContinente'] ?? '';
                            $idPais = $_POST['idPais'] ?? '';
                            $idProvincia = $_POST['idProvincia'] ?? '';
                            $idDistrito = $_POST['idDistrito'] ?? '';
                            $idPostoAdministrativoSelecionado = $_POST['idPostoAdministrativo'] ?? '';
                        } else {
                            foreach ($postosAdministrativos as $postoAdministrativo) {
                                if ($postoAdministrativo['idPostoAdministrativo'] == $idPostoAdministrativoSelecionado) {
                                    $idDistrito = $postoAdministrativo['idDistrito'];
                                }
                            }
                            foreach ($distritos as $distrito) {
                                if ($distrito['idDistrito'] == $idDistrito) {
                                    $idProvincia = $distrito['idProvincia'];
                                }
                            }
                            foreach ($provincias as $provincia) {
                                if ($provincia['idProvincia'] == $idProvincia) {
                                    $idPais = $provincia['idPais'];
                                }
                            }
                            foreach ($paises as $pais) {
                                if ($pais['idPais'] == $idPais) {
                                    $idContinente = $pais['idContinente'];
                                }
                            }
                        }
                        ?>
                        <!-- MODAL-->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="editar-<?= $localidade->getIdLocalidade() ?>">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content px-4 py-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                        <h2 class="fs-5 mb-0">Editar localidade</h2>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>

                                    <form method="post" action="#editar-<?= $localidade->getIdLocalidade() ?>">
                                        <input type="hidden" name="id" value="<?= $localidade->getIdLocalidade() ?>">

                                        <div class="d-flex gap-3">
                                            <div class="mb-3 flex-fill">
                                                <label class="form-label small mb-0"><strong>Continente</strong></label>
                                                <select name="idContinente" class="form-select bg-white bg-opacity-75 py-2">
                                                    <option value="">Selecione</option>
                                                    <?php foreach ($continentes as $continente) { ?>
                                                        <option value="<?= $continente['idContinente'] ?>"
                                                            <?= $continente['idContinente'] == $idContinente ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($continente['nomeContinente']) ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border"
                                                    formnovalidate>Filtrar países</button>
                                            </div>

                                            <div class="mb-3 flex-fill">
                                                <label class="form-label small mb-0"><strong>País</strong></label>
                                                <select name="idPais" class="form-select bg-white bg-opacity-75 py-2">
                                                    <option value="">Selecione</option>
                                                    <?php foreach ($paises as $pais) { ?>
                                                        <?php if ($pais['idContinente'] == $idContinente) { ?>
                                                            <option value="<?= $pais['idPais'] ?>"
                                                                <?= $pais['idPais'] == $idPais ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($pais['nomePais']) ?>
                                                            </option>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </select>
                                                <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border"
                                                    formnovalidate>Filtrar províncias</button>
                                            </div>

                                            <div class="mb-3 flex-fill">
                                                <label class="form-label small mb-0"><strong>Província</strong></label>
                                                <select name="idProvincia" class="form-select bg-white bg-opacity-75 py-2">
                                                    <option value="">Selecione</option>
                                                    <?php foreach ($provincias as $provincia) { ?>
                                                        <?php if ($provincia['idPais'] == $idPais) { ?>
                                                            <option value="<?= $provincia['idProvincia'] ?>"
                                                                <?= $provincia['idProvincia'] == $idProvincia ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($provincia['nomeProvincia']) ?>
                                                            </option>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </select>
                                                <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border"
                                                    formnovalidate>Filtrar distritos</button>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-3">
                                            <div class="mb-3 flex-fill">
                                                <label class="form-label small mb-0"><strong>Distrito</strong></label>
                                                <select name="idDistrito" class="form-select bg-white bg-opacity-75 py-2">
                                                    <option value="">Selecione</option>
                                                    <?php foreach ($distritos as $distrito) { ?>
                                                        <?php if ($distrito['idProvincia'] == $idProvincia) { ?>
                                                            <option value="<?= $distrito['idDistrito'] ?>"
                                                                <?= $distrito['idDistrito'] == $idDistrito ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($distrito['nomeDistrito']) ?>
                                                            </option>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </select>
                                                <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border"
                                                    formnovalidate>Filtrar postos administrativos</button>
                                            </div>

                                            <div class="mb-3 flex-fill">
                                                <div class="mb-1">
                                                    <label class="form-label small mb-0"><strong>Posto Administrativo</strong></label>
                                                </div>
                                                <select name="idPostoAdministrativo" class="form-select bg-white bg-opacity-75 py-2">
                                                    <option value="">Selecione o posto administrativo</option>
                                                    <?php foreach ($postosAdministrativos as $postoAdministrativo) { ?>
                                                        <?php if ($postoAdministrativo['idDistrito'] == $idDistrito) { ?>
                                                            <option value="<?= $postoAdministrativo['idPostoAdministrativo'] ?>"
                                                                <?= $postoAdministrativo['idPostoAdministrativo'] == $idPostoAdministrativoSelecionado ?
                                                                    'selected' : '' ?>>
                                                                <?= htmlspecialchars($postoAdministrativo['nomePostoAdministrativo']) ?>
                                                            </option>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <div class="mb-3 flex-fill">
                                                <div class="mb-1">
                                                    <label class="form-label small mb-0"><strong>Nome da localidade</strong></label>
                                                </div>
                                                <input type="text" name="atualizarLocalidade" class="form-control bg-white bg-opacity-75 py-2" value="
                                            <?= htmlspecialchars($localidade->getNomeLocalidade()) ?>">
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="guardar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- fim da modal -->
                    <?php } ?>

                    <?php foreach ($localidades as $localidade) { ?>
                        <!-- MODAL remover-->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="remover-<?= $localidade->getIdLocalidade() ?>">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content px-4 py-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                        <h2 class="fs-5 mb-0">REMOVER LOCALIDADE</h2>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>

                                    <form method="post" action="">
                                        <input type="hidden" name="id" value="<?= $localidade->getIdLocalidade() ?>">

                                        <div class="mb-3">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Remocao de localidade</strong></label>
                                            </div>
                                            <p>Tem certeza que deseja remover a localidade: <strong><?= $localidade->getNomeLocalidade() ?></strong></p>
                                            <!-- <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= htmlspecialchars($localidade->getNomeLocalidade()) ?>" readonly> -->
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="remover" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Remover</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- fim da modal -->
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