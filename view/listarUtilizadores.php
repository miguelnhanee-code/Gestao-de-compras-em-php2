<?php
// include_once("clienteController.php");
include_once __DIR__ . '/../controller/utilizadorController.php';

include_once __DIR__ . '/../controller/controllerLogin.php';

if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$perfil = $_SESSION['perfil'];

exigirPermissao('gerir_utilizador');

$perfis = listarPerfis();
$nomesPerfis = array_column($perfis, 'nomePerfil', 'idPerfil');

$utilizadores = listarUtilizador();

$pesquisa = $_POST['pesquisaCampo'] ?? '';

if (isset($_POST['pesquisarBt']) && temPermissao('pesquisar')) {
    if (!empty($pesquisa)) {
        $utilizadores = pesquisarUtilizador($pesquisa);
    }
}

if (isset($_POST['guardar']) && !empty($_POST['id'])) {
    $atual = encontraUtilizador((int) $_POST['id']);

    if ($atual) {
        $novoContacto = !empty($_POST['contacto'])
            ? $_POST['contacto']
            : $atual->getContacto();

        $novoPerfil = !empty($_POST['perfil'])
            ? $_POST['perfil']
            : $atual->getPerfil();

        $utilizador = new utilizadores(
            $atual->getIdUtilizador(),
            $atual->getNome(),
            $atual->getApelido(),
            $atual->getEmail(),
            $novoContacto,
            $atual->getUsername(),
            $atual->getSenha(),
            $novoPerfil,
            $atual->getBi(),
            $atual->getEstadoCivil(),
            $atual->getSexo()
        );

        edicaoUtilizador($utilizador);
    }

    header('Location: listarUtilizadores.php');
    exit;
}

if (isset($_POST['remover']) && !empty($_POST['id'])) {
    remocaoUtilizador((int) $_POST['id']);

    header('Location: listarUtilizadores.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LISTAR UTILIZADORES</title>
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
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="<?= $paginaCliente ?>"><span></span>CLIENTE</a>

            <?php } ?>

            <?php if (temPermissao('gerir_utilizador')) { ?>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white active bg-primary text-white" href="cadastarUtilizadores.php"><span></span>UTILIZADORES</a>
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
                <a href="cadastarUtilizadores.php" class="nav-link px-1 py-2 small text-secondary">CADASTRO DE UTILIZADORES</a>
                <div class="nav-link px-1 py-2 small active fw-bold text-success">LISTA DE UTILIZADORES</div>
            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">

                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0"><strong>Lista de Utilizadores</strong></h1>
                </div>

                <?php if (temPermissao('pesquisar')) { ?>
                    <form method="post" action="listarUtilizadores.php">
                        <div class="d-flex gap-3">
                            <div class="mb-3 col-4">
                                <input
                                    type="text"
                                    name="pesquisaCampo"
                                    class="form-control bg-white bg-opacity-75 py-2"
                                    placeholder="Pesquisar utilizador"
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
                                <th class="bg-primary text-white fw-normal">Nome</th>
                                <th class="bg-primary text-white fw-normal">Apelido</th>
                                <th class="bg-primary text-white fw-normal">Contacto</th>
                                <th class="bg-primary text-white fw-normal">Email</th>
                                <th class="bg-primary text-white fw-normal">Username</th>
                                <th class="bg-primary text-white fw-normal">Perfil</th>
                                <th class="bg-primary text-white fw-normal">Genero</th>
                                <th class="bg-primary text-white fw-normal">Estado Civil</th>
                                <th class="bg-primary text-white fw-normal">Numero de BI</th>
                                <th class="bg-primary text-white fw-normal">Acoes</th>
                            </tr>
                        </thead>

                        <?php if (count($utilizadores) == 0) { ?>
                            <tr>
                                <td colspan="11">SEM NENHUM UTILIZADOR REGISTADO</td>
                            </tr>
                        <?php } else { ?>

                            <?php foreach ($utilizadores as $utilizador) { ?>
                                <tr>
                                    <td><?= $utilizador->getIdUtilizador() ?></td>
                                    <td><?= $utilizador->getNome() ?></td>
                                    <td><?= $utilizador->getApelido() ?></td>
                                    <td><?= $utilizador->getContacto() ?></td>
                                    <td><?= $utilizador->getEmail() ?></td>
                                    <td><?= $utilizador->getUsername() ?></td>
                                    <td><?= $nomesPerfis[$utilizador->getPerfil()] ?? $utilizador->getPerfil() ?></td>
                                    <td><?= $utilizador->getSexo() ?></td>
                                    <td><?= $utilizador->getEstadoCivil() ?></td>
                                    <td><?= $utilizador->getBi() ?></td>
                                    <td>
                                        <div class="d-flex gap-2">

                                            <?php if (temPermissao('actualizar')) { ?>
                                                <a href="#editar-<?= $utilizador->getIdUtilizador() ?>" data-bs-toggle="modal" class="btn btn-sm btn-atualizar fw-bold">Editar</a>
                                            <?php } ?>

                                            <?php if (temPermissao('remover')) { ?>
                                                <a href="#removerModal-<?= $utilizador->getIdUtilizador() ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold">Remover</a>
                                            <?php } ?>

                                            <a href="#resetarModal-<?= $utilizador->getIdUtilizador() ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold">Resetar Senha</a>

                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>

                        <?php } ?>
                    </table>

                    <?php for ($i = 0; $i < count($utilizadores); $i++) { ?>

                        <!-- MODAL EDITAR -->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="editar-<?= $utilizadores[$i]->getIdUtilizador() ?>">
                            <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Editar utilizador</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="listarUtilizadores.php">
                                    <input type="hidden" name="id" value="<?= $utilizadores[$i]->getIdUtilizador() ?>">

                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Nome</strong></label>
                                            </div>
                                            <input type="text" name="nome" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getNome() ?>" required readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Apelido</strong></label>
                                            </div>
                                            <input type="text" name="apelido" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getApelido() ?>" required readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Email</strong></label>
                                            </div>
                                            <input type="email" name="email" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getEmail() ?>" required readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Contacto</strong></label>
                                            </div>
                                            <input type="text" name="contacto" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getContacto() ?>" required>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Username</strong></label>
                                            </div>
                                            <input type="text" name="username" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getUsername() ?>" required readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <label class="form-label small mb-0"><strong>Perfil</strong></label>
                                            <select name="perfil" class="form-select bg-white bg-opacity-75 py-2">
                                                <?php foreach ($perfis as $p) { ?>
                                                    <option
                                                        value="<?= $p['nomePerfil'] ?>"
                                                        <?= $utilizadores[$i]->getPerfil() == $p['idPerfil'] ? 'selected' : '' ?>>
                                                        <?= $p['nomePerfil'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Genero</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getSexo() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Estado Civil</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getEstadoCivil() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Numero de BI</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getBi() ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="guardar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Guardar</button>
                                    </div>
                                </form>
                            </div></div>
                        </div>

                    <?php } ?>

                    <?php for ($i = 0; $i < count($utilizadores); $i++) { ?>

                        <!-- MODAL REMOVER -->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="removerModal-<?= $utilizadores[$i]->getIdUtilizador() ?>">
                            <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Remover utilizador</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $utilizadores[$i]->getIdUtilizador() ?>">

                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Email</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getEmail() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Apelido do Utilizador</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getApelido() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Contacto</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getContacto() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Username</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getUsername() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <label class="form-label small mb-0"><strong>Perfil</strong></label>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $nomesPerfis[$utilizadores[$i]->getPerfil()] ?? $utilizadores[$i]->getPerfil() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Nome</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getNome() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Genero</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getSexo() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Estado Civil</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getEstadoCivil() ?>" readonly>
                                        </div>

                                        <div class="col-6 mb-2">
                                            <div class="mb-1">
                                                <label class="form-label small mb-0"><strong>Numero de BI</strong></label>
                                            </div>
                                            <input type="text" class="form-control bg-white bg-opacity-75 py-2" value="<?= $utilizadores[$i]->getBi() ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="remover" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Remover</button>
                                    </div>
                                </form>
                            </div></div>
                        </div>

                    <?php } ?>

                    <?php for ($i = 0; $i < count($utilizadores); $i++) { ?>

                        <!-- MODAL RESETAR SENHA -->
                        <div class="modal fade" tabindex="-1" aria-hidden="true" id="resetarModal-<?= $utilizadores[$i]->getIdUtilizador() ?>">
                            <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content px-4 py-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <h2 class="fs-5 mb-0">Resetar senha</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                </div>

                                <form method="post" action="">
                                    <input type="hidden" name="id" value="<?= $utilizadores[$i]->getIdUtilizador() ?>">

                                    <p>
                                        Tem certeza que deseja resetar a senha de<br>
                                        <strong><?= $utilizadores[$i]->getNome() ?> <?= $utilizadores[$i]->getApelido() ?></strong>
                                        (<?= $utilizadores[$i]->getUsername() ?>)?
                                    </p>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="resetar" class="btn btn-botao fw-bold px-4 py-2 text-nowrap">Sim, resetar</button>
                                    </div>
                                </form>
                            </div></div>
                        </div>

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