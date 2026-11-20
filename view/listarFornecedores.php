<?php
include_once __DIR__ . '/../controller/controllerFornecedor.php';
include_once __DIR__ . '/../controller/bairroController.php';

include_once __DIR__ . '/../controller/controllerLogin.php';
if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$perfil = $_SESSION['perfil'];
exigirPermissao('listar');

$fornecedores = listarFornecedor();
$continentes = listarContinentesFornecedor();
$paises = listarPaisesFornecedor();
$provincias = listarProvinciasFornecedor();
$distritos = listarDistritosFornecedor();
$postos = listarPostosFornecedor();
$localidades = listarLocalidades();
$bairros = listarBairro();

if (isset($_POST['remover']) && temPermissao('remover')) {
    global $conexao;
    remocaoFornecedor($_POST['id']);
    header('Location: listarFornecedores.php');
}

if (
    isset($_POST['guardar']) && temPermissao('actualizar') && !empty($_POST['id']) &&
    !empty($_POST['nome']) && !empty($_POST['contacto']) && !empty($_POST['email'])
    && !empty($_POST['idProvincia']) && !empty($_POST['idDistrito']) && !empty($_POST['idPostoAdministrativo'])
    && !empty($_POST['idBairro']) && !empty($_POST['quarteirao']) && !empty($_POST['nrEmpresa'])
) {
    $fornecedor = encontraFornecedor($_POST['id']);

    if ($fornecedor) {
        $fornecedor->setNomeFornecedor($_POST['nome']);
        $fornecedor->setTelefone($_POST['contacto']);
        $fornecedor->setEmail($_POST['email']);
        $fornecedor->setIdProvincia($_POST['idProvincia']);
        $fornecedor->setIdDistrito($_POST['idDistrito']);
        $fornecedor->setIdPostoAdministrativo($_POST['idPostoAdministrativo']);
        $fornecedor->setIdBairro($_POST['idBairro']);
        $fornecedor->setQuarteirao($_POST['quarteirao']);
        $fornecedor->setNrEmpresa($_POST['nrEmpresa']);
        edicaoFornecedor($fornecedor);
    }
    header('Location: listarFornecedores.php#');
}

$fornecedores = listarFornecedor();
$pesquisa = $_POST['pesquisaCampo'] ?? '';
if (isset($_POST['pesquisarBt']) && temPermissao('pesquisar')) {
    if (!empty($pesquisa)) {
        $fornecedores = pesquisarFornecedor($pesquisa);
    }
}

?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>LISTAR FORNECEDOR</title>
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
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white active bg-primary text-white" href="<?= $paginaFornecedor ?>"><span></span>FORNECEDOR</a>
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
                <?php if (temPermissao('criar')) { ?><a href="cadastrarFornecedor.php" class="nav-link px-1 py-2 small text-secondary">CADASTRO DE FORNECEDOR</a><?php } ?>
                <div class="nav-link px-1 py-2 small active fw-bold text-success">LISTA DE FORNECEDORES</div>
            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">

                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0"><strong>Lista de Fornecedores</strong></h1>
                </div>

                <?php if (temPermissao('pesquisar')) { ?>
                    <form method="post">
                        <div class="d-flex gap-3">
                            <div class="mb-3 col-4">
                                <input type="text" name="pesquisaCampo" class="form-control bg-white bg-opacity-75 py-2" placeholder="Pesquisar " value="<?= $pesquisa ?>">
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
                                <th class="bg-primary text-white fw-normal">Nome do Fornecedor</th>
                                <th class="bg-primary text-white fw-normal">Contacto</th>
                                <th class="bg-primary text-white fw-normal">Email</th>
                                <th class="bg-primary text-white fw-normal">Continente</th>
                                <th class="bg-primary text-white fw-normal">País</th>
                                <th class="bg-primary text-white fw-normal">Provincia</th>
                                <th class="bg-primary text-white fw-normal">Distrito</th>
                                <th class="bg-primary text-white fw-normal">Posto Administrativo</th>
                                <!-- endereco  -->
                                <th class="bg-primary text-white fw-normal">Endereco</th>
                                <!-- <th class="bg-primary text-white fw-normal">Quarteirão</th>
                                <th class="bg-primary text-white fw-normal">Nº da Empresa</th> -->
                                <th class="bg-primary text-white fw-normal">Acao</th>
                            </tr>
                        </thead>

                        <?php if (count($fornecedores) == 0) { ?>
                            <tr>
                                <td>SEM NENHUM FORNECEDOR REGISTADO</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($fornecedores as $fornecedor) { ?>

                                <tr>
                                    <td><?= $fornecedor->getIdFornecedor() ?></td>
                                    <td><?= $fornecedor->getNomeFornecedor() ?></td>
                                    <td><?= $fornecedor->getTelefone() ?></td>
                                    <td><?= $fornecedor->getEmail() ?></td>
                                    <td><?= $fornecedor->getNomeContinente() ?></td>
                                    <td><?= $fornecedor->getNomePais() ?></td>
                                    <td><?= $fornecedor->getNomeProvincia() ?></td>
                                    <td><?= $fornecedor->getNomeDistrito() ?></td>
                                    <td><?= $fornecedor->getNomePostoAdministrativo() ?></td>
                                    <td><?= "Bairro:" . $fornecedor->getNomeBairro() .  "  Q:" . $fornecedor->getQuarteirao() . " N:" . $fornecedor->getNrEmpresa() ?></td>
                                    <!-- <td><?= $fornecedor->getQuarteirao() ?></td>
                                    <td><?= $fornecedor->getNrEmpresa() ?></td> -->

                                    <td>
                                        <div class="d-flex gap-2">


                                            <form method="post">

                                                <?php
                                                if (temPermissao('actualizar') || temPermissao('remover')) { ?>
                                                    <input type="hidden" name="id" value="<?= $fornecedor->getIdFornecedor() ?>">

                                                    <?php
                                                    if (temPermissao('actualizar')) {
                                                    ?>
                                                        <a href="#editar-<?= $fornecedor->getIdFornecedor() ?>" data-bs-toggle="modal" class="btn btn-sm btn-atualizar fw-bold">
                                                            Editar
                                                        </a>
                                                    <?php } ?>

                                                    <?php
                                                    if (temPermissao('remover')) {
                                                    ?>
                                                        <a href="#remover-<?= $fornecedor->getIdFornecedor() ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold">
                                                            Remover
                                                        </a>
                                                    <?php } ?>

                                                <?php } ?>

                                            </form>
                                        </div>
                                    </td>
                                </tr>
                        <?php }
                        } ?>

                    </table>

                    <?php foreach ($fornecedores as $fornecedor) {
                        $idFornecedor = $fornecedor->getIdFornecedor();

                        // Valores actuais (deduzidos da província do fornecedor)
                        $provinciaSelecionada = $fornecedor->getIdProvincia();
                        $distritoSelecionado  = $fornecedor->getIdDistrito();
                        $postoSelecionado     = $fornecedor->getIdPostoAdministrativo();
                        $paisSelecionado = '';
                        $continenteSelecionado = '';
                        foreach ($provincias as $provincia) {
                            if ((string)$provincia['idProvincia'] === (string)$provinciaSelecionada) {
                                $paisSelecionado = $provincia['idPais'];
                            }
                        }
                        foreach ($paises as $pais) {
                            if ((string)$pais['idPais'] === (string)$paisSelecionado) {
                                $continenteSelecionado = $pais['idContinente'];
                            }
                        }

                        // Localidade actual (deduzida do bairro do fornecedor)
                        $bairroSelecionado = $fornecedor->getIdBairro();
                        $localidadeSelecionada = '';
                        foreach ($bairros as $bairro) {
                            if ((string)$bairro->getIdBairro() === (string)$bairroSelecionado) {
                                $localidadeSelecionada = $bairro->getIdLocalidade();
                            }
                        }

                        // Se o utilizador carregou num botão "Filtrar" deste modal, usa o que foi seleccionado
                        if (isset($_POST['filtrarEditar'], $_POST['id']) && $_POST['id'] == $idFornecedor) {
                            $continenteSelecionado = $_POST['idContinente'] ?? '';
                            $paisSelecionado = $_POST['idPais'] ?? '';
                            $provinciaSelecionada = $_POST['idProvincia'] ?? '';
                            $distritoSelecionado = $_POST['idDistrito'] ?? '';
                            $postoSelecionado = $_POST['idPostoAdministrativo'] ?? '';
                            $localidadeSelecionada = $_POST['idLocalidade'] ?? '';
                            $bairroSelecionado = $_POST['idBairro'] ?? '';

                            $nomeEditar = $_POST['nome'] ?? '';
                            $contactoEditar = $_POST['contacto'] ?? '';
                            $emailEditar = $_POST['email'] ?? '';
                            $quarteiraoEditar = $_POST['quarteirao'] ?? '';
                            $nrEmpresaEditar = $_POST['nrEmpresa'] ?? '';
                        } else {
                            $nomeEditar = $fornecedor->getNomeFornecedor();
                            $contactoEditar = $fornecedor->getTelefone();
                            $emailEditar = $fornecedor->getEmail();
                            $quarteiraoEditar = $fornecedor->getQuarteirao();
                            $nrEmpresaEditar = $fornecedor->getNrEmpresa();
                        }
                    ?>
                        <!-- MODAL-->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="editar-<?= $idFornecedor ?>">
                            <!-- -->
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Editar Fornecedor</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="listarFornecedores.php#editar-<?= $idFornecedor ?>">
                                    <input type="hidden" name="id" value="<?= $idFornecedor ?>">

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Nome do fornecedor</strong></label>
                                        </div>
                                        <input type="text" name="nome" class="form-control bg-white bg-opacity-75 py-2" value="<?= $nomeEditar ?>">
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Contacto</strong></label>
                                            </div>
                                            <input type="number" name="contacto" class="form-control bg-white bg-opacity-75 py-2" value="<?= $contactoEditar ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Email</strong></label>
                                            </div>
                                            <input type="email" name="email" class="form-control bg-white bg-opacity-75 py-2" value="<?= $emailEditar ?>">
                                        </div>
                                    </div>

                                    <!-- Continente > País > Província -->
                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Continente</strong></label>
                                            </div>
                                            <select name="idContinente" class="form-select bg-white bg-opacity-75 py-2">
                                                <option value="">Selecione</option>
                                                <?php foreach ($continentes as $continente) { ?>
                                                    <option value="<?= $continente['idContinente'] ?>" <?= (string)$continente['idContinente'] === (string)$continenteSelecionado ? 'selected' : '' ?>><?= $continente['nomeContinente'] ?></option>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" name="filtrarEditar" class="btn btn-sm btn-atualizar fw-bold" formnovalidate>Filtrar países</button>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>País</strong></label>
                                            </div>
                                            <select name="idPais" class="form-select bg-white bg-opacity-75 py-2">
                                                <option value="">Selecione</option>
                                                <?php foreach ($paises as $pais) { ?>
                                                    <?php if ((string)$pais['idContinente'] === (string)$continenteSelecionado) { ?>
                                                        <option value="<?= $pais['idPais'] ?>" <?= (string)$pais['idPais'] === (string)$paisSelecionado ? 'selected' : '' ?>><?= $pais['nomePais'] ?></option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" name="filtrarEditar" class="btn btn-sm btn-atualizar fw-bold" formnovalidate>Filtrar províncias</button>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Província</strong></label>
                                            </div>
                                            <select name="idProvincia" class="form-select bg-white bg-opacity-75 py-2">
                                                <option value="">Selecione</option>
                                                <?php foreach ($provincias as $provincia) { ?>
                                                    <?php if ((string)$provincia['idPais'] === (string)$paisSelecionado) { ?>
                                                        <option value="<?= $provincia['idProvincia'] ?>" <?= (string)$provincia['idProvincia'] === (string)$provinciaSelecionada ? 'selected' : '' ?>><?= $provincia['nomeProvincia'] ?></option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" name="filtrarEditar" class="btn btn-sm btn-atualizar fw-bold" formnovalidate>Filtrar distritos</button>
                                        </div>
                                    </div>

                                    <!-- Distrito > Posto Administrativo > Localidade -->
                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Distrito</strong></label>
                                            </div>
                                            <select name="idDistrito" class="form-select bg-white bg-opacity-75 py-2">
                                                <option value="">Selecione</option>
                                                <?php foreach ($distritos as $distrito) { ?>
                                                    <?php if ((string)$distrito['idProvincia'] === (string)$provinciaSelecionada) { ?>
                                                        <option value="<?= $distrito['idDistrito'] ?>" <?= (string)$distrito['idDistrito'] === (string)$distritoSelecionado ? 'selected' : '' ?>><?= $distrito['nomeDistrito'] ?></option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" name="filtrarEditar" class="btn btn-sm btn-atualizar fw-bold" formnovalidate>Filtrar postos</button>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Posto Administrativo</strong></label>
                                            </div>
                                            <select name="idPostoAdministrativo" class="form-select bg-white bg-opacity-75 py-2">
                                                <option value="">Selecione</option>
                                                <?php foreach ($postos as $posto) { ?>
                                                    <?php if ((string)$posto['idDistrito'] === (string)$distritoSelecionado) { ?>
                                                        <option value="<?= $posto['idPostoAdministrativo'] ?>" <?= (string)$posto['idPostoAdministrativo'] === (string)$postoSelecionado ? 'selected' : '' ?>><?= $posto['nomePostoAdministrativo'] ?></option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" name="filtrarEditar" class="btn btn-sm btn-atualizar fw-bold" formnovalidate>Filtrar localidades</button>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Localidade</strong></label>
                                            </div>
                                            <select name="idLocalidade" class="form-select bg-white bg-opacity-75 py-2">
                                                <option value="">Selecione</option>
                                                <?php foreach ($localidades as $localidade) { ?>
                                                    <?php if ((string)$localidade['idPostoAdministrativo'] === (string)$postoSelecionado) { ?>
                                                        <option value="<?= $localidade['idLocalidade'] ?>" <?= (string)$localidade['idLocalidade'] === (string)$localidadeSelecionada ? 'selected' : '' ?>><?= $localidade['nomeLocalidade'] ?></option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" name="filtrarEditar" class="btn btn-sm btn-atualizar fw-bold" formnovalidate>Filtrar bairros</button>
                                        </div>
                                    </div>

                                    <!-- Bairro > Quarteirão > Nº da Empresa -->
                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Bairro</strong></label>
                                            </div>
                                            <select name="idBairro" class="form-select bg-white bg-opacity-75 py-2">
                                                <option value="">Selecione</option>
                                                <?php foreach ($bairros as $bairro) { ?>
                                                    <?php if ((string)$bairro->getIdLocalidade() === (string)$localidadeSelecionada) { ?>
                                                        <option value="<?= $bairro->getIdBairro() ?>" <?= (string)$bairro->getIdBairro() === (string)$bairroSelecionado ? 'selected' : '' ?>><?= $bairro->getNomeBairro() ?></option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Quarteirão</strong></label>
                                            </div>
                                            <input type="text" name="quarteirao" class="form-control bg-white bg-opacity-75 py-2" value="<?= $quarteiraoEditar ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Nº da Empresa</strong></label>
                                            </div>
                                            <input type="text" name="nrEmpresa" class="form-control bg-white bg-opacity-75 py-2" value="<?= $nrEmpresaEditar ?>">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="guardar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Guardar</button>
                                    </div>
                                </form>
                            </div></div>
                        </div>
                        <!-- fim da modal -->
                    <?php } ?>

                    <?php foreach ($fornecedores as $fornecedor) { ?>
                        <!-- MODAL-->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="remover-<?= $fornecedor->getIdFornecedor() ?>">
                            <!-- -->
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Remover Fornecedor</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $fornecedor->getIdFornecedor() ?>">

                                    <div class="mb-3">
                                        <div class="mb-1">
                                            <label class="form-label small mb-0"><strong>Nome do fornecedor</strong></label>
                                        </div>
                                        <input type="text" name="nome" class="form-control bg-white bg-opacity-75 py-2" value="<?= $fornecedor->getNomeFornecedor() ?>">
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Contacto</strong></label>
                                            </div>
                                            <input type="number" name="contacto" class="form-control bg-white bg-opacity-75 py-2" value="<?= $fornecedor->getTelefone() ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Email</strong></label>
                                            </div>
                                            <input type="email" name="email" class="form-control bg-white bg-opacity-75 py-2" value="<?= $fornecedor->getEmail() ?>">
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Provincia</strong></label>
                                            </div>
                                            <select name="idProvincia" class="form-select bg-white bg-opacity-75 py-2">
                                                <?php foreach ($provincias as $provincia) { ?>
                                                    <option value="<?= $provincia['idProvincia'] ?>"
                                                        <?= $provincia['idProvincia'] == $fornecedor->getIdProvincia() ? 'selected' : '' ?>>
                                                        <?= $provincia['nomeProvincia'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Distrito</strong></label>
                                            </div>
                                            <select name="idDistrito" class="form-select bg-white bg-opacity-75 py-2">
                                                <?php foreach ($distritos as $distrito) { ?>
                                                    <option value="<?= $distrito['idDistrito'] ?>"
                                                        <?= $distrito['idDistrito'] == $fornecedor->getIdDistrito() ? 'selected' : '' ?>>
                                                        <?= $distrito['nomeDistrito'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Posto Administrativo</strong></label>
                                            </div>
                                            <select name="idPostoAdministrativo" class="form-select bg-white bg-opacity-75 py-2">
                                                <?php foreach ($postos as $posto) { ?>
                                                    <option value="<?= $posto['idPostoAdministrativo'] ?>"
                                                        <?= $posto['idPostoAdministrativo'] == $fornecedor->getIdPostoAdministrativo() ? 'selected' : '' ?>>
                                                        <?= $posto['nomePostoAdministrativo'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Bairro</strong></label>
                                            </div>
                                            <select name="idBairro" class="form-select bg-white bg-opacity-75 py-2">
                                                <?php foreach ($bairros as $bairro) { ?>
                                                    <option value="<?= $bairro->getIdBairro() ?>"
                                                        <?= $bairro->getIdBairro() == $fornecedor->getIdBairro() ? 'selected' : '' ?>>
                                                        <?= $bairro->getNomeBairro() ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3">
                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Quarteirão</strong></label>
                                            </div>
                                            <input type="text" name="quarteirao" class="form-control bg-white bg-opacity-75 py-2" value="<?= $fornecedor->getQuarteirao() ?>">
                                        </div>

                                        <div class="mb-3 flex-fill">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Nº da Empresa</strong></label>
                                            </div>
                                            <input type="text" name="nrEmpresa" class="form-control bg-white bg-opacity-75 py-2" value="<?= $fornecedor->getNrEmpresa() ?>">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="remover" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Remover</button>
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

</html>