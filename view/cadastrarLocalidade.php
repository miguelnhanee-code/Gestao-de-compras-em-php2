<?php
include_once(__DIR__ . "/../controller/localidadeController.php");
include_once(__DIR__ . "/../controller/postoAdministrativoController.php");
include_once(__DIR__ . "/../controller/controllerFornecedor.php");

include_once __DIR__ . '/../controller/controllerLogin.php';
if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$perfil = $_SESSION['perfil'];
exigirPermissao('criar');

// listas completas
$continentes = listarContinentesFornecedor();
$paises      = listarPaisesFornecedor();
$provincias  = listarProvinciasFornecedor();
$distritos   = listarDistritosFornecedor();
$postos      = listarPostosFornecedor();

// valores escolhidos
$idContinente          = $_POST['idContinente'] ?? '';
$idPais                = $_POST['idPais'] ?? '';
$idProvincia           = $_POST['idProvincia'] ?? '';
$idDistrito            = $_POST['idDistrito'] ?? '';
$idPostoAdministrativo = $_POST['idPostoAdministrativo'] ?? '';


if (isset($_POST['gravar'])) {
    if (!empty($_POST['nomeLocalidade']) && !empty($_POST['idPostoAdministrativo'])) {
        $localidade = new Localidade(null, $_POST['nomeLocalidade'], $_POST['idPostoAdministrativo'], null);
        criacaoLocalidade($localidade);
    }
}

?>

<!DOCTYPE html>
<html lang='pt'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>CADASTRAR LOCALIDADE</title>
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
                <div class="nav-link px-1 py-2 small active fw-bold text-success">CADASTRO DE LOCALIDADE</div>
                <?php if (temPermissao('listar')) { ?><a href="listarLocalidade.php" class="nav-link px-1 py-2 small text-secondary">LISTA DE LOCALIDADES</a><?php } ?>

            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">
                <form method="post">

                    <div class="mb-4 pb-3 border-bottom">
                        <h1 class="fs-5 mb-0"><strong>Nova Localidade</strong></h1>
                    </div>

                    <div class="mb-3 flex-fill">
                        <label class="form-label small mb-0"><strong>Continente</strong></label>
                        <select name="idContinente" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione</option>
                            <?php foreach ($continentes as $c) { ?>
                                <option value="<?= $c['idContinente'] ?>"
                                    <?= $c['idContinente'] == $idContinente ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nomeContinente']) ?>
                                </option>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap" formnovalidate>Filtrar países</button>
                    </div>

                    <div class="mb-3 flex-fill">
                        <label class="form-label small mb-0"><strong>País</strong></label>
                        <select name="idPais" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione</option>
                            <?php foreach ($paises as $pa) { ?>
                                <?php if ($pa['idContinente'] == $idContinente) { ?>
                                    <option value="<?= $pa['idPais'] ?>"
                                        <?= $pa['idPais'] == $idPais ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($pa['nomePais']) ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap" formnovalidate>Filtrar províncias</button>
                    </div>

                    <div class="mb-3 flex-fill">
                        <label class="form-label small mb-0"><strong>Província</strong></label>
                        <select name="idProvincia" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione</option>
                            <?php foreach ($provincias as $p) { ?>
                                <?php if ($p['idPais'] == $idPais) { ?>
                                    <option value="<?= $p['idProvincia'] ?>"
                                        <?= $p['idProvincia'] == $idProvincia ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['nomeProvincia']) ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap" formnovalidate>Filtrar distritos</button>
                    </div>

                    <div class="mb-3 flex-fill">
                        <label class="form-label small mb-0"><strong>Distrito</strong></label>
                        <select name="idDistrito" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione</option>
                            <?php foreach ($distritos as $d) { ?>
                                <?php if ($d['idProvincia'] == $idProvincia) { ?>
                                    <option value="<?= $d['idDistrito'] ?>"
                                        <?= $d['idDistrito'] == $idDistrito ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($d['nomeDistrito']) ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap" formnovalidate>Filtrar postos administrativos</button>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Posto Administrativo</strong></label>
                        </div>
                        <select name="idPostoAdministrativo" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione o posto administrativo</option>

                            <?php foreach ($postos as $posto) { ?>
                                <?php if ($posto['idDistrito'] == $idDistrito) { ?>
                                    <option value="<?= $posto['idPostoAdministrativo'] ?>"
                                        <?= $posto['idPostoAdministrativo'] == $idPostoAdministrativo ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($posto['nomePostoAdministrativo']) ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Nome da localidade</strong></label>
                        </div>
                        <input type="text" name="nomeLocalidade" class="form-control bg-white bg-opacity-75 py-2">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" name="gravar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap" >Cadastrar localidade</button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../javaScript/validacao.js"></script>
</body>

</html>