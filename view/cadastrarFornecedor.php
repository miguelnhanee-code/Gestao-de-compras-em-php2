<?php
include_once(__DIR__ . "/../controller/controllerFornecedor.php");
include_once(__DIR__ . "/../controller/bairroController.php");

include_once __DIR__ . '/../controller/controllerLogin.php';
if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$perfil = $_SESSION['perfil'] ?? '';
exigirPermissao('criar');

// listas completas
$continentes = listarContinentesFornecedor();
$paises      = listarPaisesFornecedor();
$provincias  = listarProvinciasFornecedor();
$distritos   = listarDistritosFornecedor();
$postos      = listarPostosFornecedor();
$localidades = listarLocalidades();
$bairros     = listarBairro();

// valores escolhidos
$idContinente = $_POST['idContinente'] ?? '';
$idPais       = $_POST['idPais'] ?? '';
$idProvincia  = $_POST['idProvincia'] ?? '';
$idDistrito   = $_POST['idDistrito'] ?? '';
$idPosto      = $_POST['idPostoAdministrativo'] ?? '';
$idLocalidade = $_POST['idLocalidade'] ?? '';
$idBairro     = $_POST['idBairro'] ?? '';

if (isset($_POST['gravar'])) {
    if (
        !empty($_POST['nomeFornecedor']) &&
        !empty($_POST['contacto']) &&
        !empty($_POST['email']) &&
        !empty($idProvincia) &&
        !empty($idDistrito) &&
        !empty($idPosto) &&
        !empty($idBairro) &&
        !empty($_POST['quarteirao']) &&
        !empty($_POST['nrEmpresa'])
    ) {
        $fornecedor = new Fornecedor(
            null,
            trim($_POST['nomeFornecedor']),
            $_POST['contacto'],
            trim($_POST['email']),
            $idProvincia,
            null,
            $idDistrito,
            null,
            $idPosto,
            null,
            $idBairro,
            null,
            trim($_POST['quarteirao']),
            trim($_POST['nrEmpresa'])
        );
        criacaoFornecedor($fornecedor);
    } else {
        echo "Preencha todos os campos, incluindo a localização até ao bairro.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CADASTRAR FORNECEDOR</title>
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
                <div class="nav-link px-1 py-2 small active fw-bold text-success">CADASTRO DE FORNECEDORES</div>
                <?php if (temPermissao('listar')) { ?><a href="listarFornecedores.php" class="nav-link px-1 py-2 small text-secondary">LISTA DE FORNECEDORES</a><?php } ?>
            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">
                <form method="post">

                    <!-- Botão por omissão (Enter): grava em vez de filtrar -->
                    <button type="submit" name="gravar" class="d-none" tabindex="-1" aria-hidden="true"></button>

                    <div class="mb-4 pb-3 border-bottom">
                        <h1 class="fs-5 mb-0"><strong>Novo fornecedor</strong></h1>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Nome do fornecedor</strong></label>
                        </div>
                        <input type="text" name="nomeFornecedor" class="form-control bg-white bg-opacity-75 py-2" value="<?= $_POST['nomeFornecedor'] ?? '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Contacto</strong></label>
                        </div>
                        <input type="number" name="contacto" class="form-control bg-white bg-opacity-75 py-2" value="<?= $_POST['contacto'] ?? '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Email</strong></label>
                        </div>
                        <input type="email" name="email" class="form-control bg-white bg-opacity-75 py-2" value="<?= $_POST['email'] ?? '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Continente</strong></label>
                        </div>
                        <select name="idContinente" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione</option>
                            <?php foreach ($continentes as $continente) { ?>
                                <option value="<?= $continente['idContinente'] ?>"
                                    <?= $continente['idContinente'] == $idContinente ? 'selected' : '' ?>>
                                    <?= $continente['nomeContinente'] ?>
                                </option>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border" formnovalidate>Filtrar países</button>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>País</strong></label>
                        </div>
                        <select name="idPais" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione</option>
                            <?php foreach ($paises as $pais) { ?>
                                <?php if ($pais['idContinente'] == $idContinente) { ?>
                                    <option value="<?= $pais['idPais'] ?>"
                                        <?= $pais['idPais'] == $idPais ? 'selected' : '' ?>>
                                        <?= $pais['nomePais'] ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border" formnovalidate>Filtrar províncias</button>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Província</strong></label>
                        </div>
                        <select name="idProvincia" class="form-select bg-white bg-opacity-75 py-2" required>
                            <option value="">Selecione</option>
                            <?php foreach ($provincias as $provincia) { ?>
                                <?php if ($provincia['idPais'] == $idPais) { ?>
                                    <option value="<?= $provincia['idProvincia'] ?>"
                                        <?= $provincia['idProvincia'] == $idProvincia ? 'selected' : '' ?>>
                                        <?= $provincia['nomeProvincia'] ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border" formnovalidate>Filtrar distritos</button>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Distrito</strong></label>
                        </div>
                        <select name="idDistrito" class="form-select bg-white bg-opacity-75 py-2" required>
                            <option value="">Selecione</option>
                            <?php foreach ($distritos as $distrito) { ?>
                                <?php if ($distrito['idProvincia'] == $idProvincia) { ?>
                                    <option value="<?= $distrito['idDistrito'] ?>"
                                        <?= $distrito['idDistrito'] == $idDistrito ? 'selected' : '' ?>>
                                        <?= $distrito['nomeDistrito'] ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border" formnovalidate>Filtrar postos</button>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Posto Administrativo</strong></label>
                        </div>
                        <select name="idPostoAdministrativo" class="form-select bg-white bg-opacity-75 py-2" required>
                            <option value="">Selecione</option>
                            <?php foreach ($postos as $posto) { ?>
                                <?php if ($posto['idDistrito'] == $idDistrito) { ?>
                                    <option value="<?= $posto['idPostoAdministrativo'] ?>"
                                        <?= $posto['idPostoAdministrativo'] == $idPosto ? 'selected' : '' ?>>
                                        <?= $posto['nomePostoAdministrativo'] ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border" formnovalidate>Filtrar localidades</button>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Localidade</strong></label>
                        </div>
                        <select name="idLocalidade" class="form-select bg-white bg-opacity-75 py-2">
                            <option value="">Selecione</option>
                            <?php foreach ($localidades as $l) { ?>
                                <?php if ($l['idPostoAdministrativo'] == $idPosto) { ?>
                                    <option value="<?= $l['idLocalidade'] ?>"
                                        <?= $l['idLocalidade'] == $idLocalidade ? 'selected' : '' ?>>
                                        <?= $l['nomeLocalidade'] ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                        <button type="submit" name="filtrar" class="btn btn-sm mt-2 btn-light border" formnovalidate>Filtrar bairros</button>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Bairro</strong></label>
                        </div>
                        <select name="idBairro" class="form-select bg-white bg-opacity-75 py-2" required>
                            <option value="">Selecione</option>
                            <?php foreach ($bairros as $bairro) { ?>
                                <?php if ($bairro->getIdLocalidade() == $idLocalidade) { ?>
                                    <option value="<?= $bairro->getIdBairro() ?>"
                                        <?= $bairro->getIdBairro() == $idBairro ? 'selected' : '' ?>>
                                        <?= $bairro->getNomeBairro() ?>
                                    </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Quarteirão</strong></label>
                        </div>
                        <input type="text" name="quarteirao" class="form-control bg-white bg-opacity-75 py-2" value="<?= $_POST['quarteirao'] ?? '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <div class="mb-1">
                            <label class="form-label small mb-0"><strong>Nº da Empresa</strong></label>
                        </div>
                        <input type="text" name="nrEmpresa" class="form-control bg-white bg-opacity-75 py-2" value="<?= $_POST['nrEmpresa'] ?? '' ?>" required>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" name="gravar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Cadastrar fornecedor</button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../javaScript/validacao.js"></script>
</body>

</html>