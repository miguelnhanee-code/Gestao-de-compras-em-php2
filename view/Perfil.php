<?php

include_once(__DIR__ . "/../controller/controllerPerfil.php");
include_once __DIR__ . '/../controller/controllerLogin.php';
if (!$sessao->esta_logado()) {
    header("Location: Login.php");
    exit();
}
$perfil = $_SESSION['perfil'];
exigirPermissao('gerir_utilizador');

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$nome = '';
if (isset($_SESSION['nome'])) {
    $nome = $_SESSION['nome'];
}

$mensagem = '';
$permissoes = listarPermissoes();

// Criar um perfil novo
if (isset($_POST['guardar'])) {
    if (!empty($_POST['nomePerfil'])) {
        $mensagem = criacaoPerfil(new Perfil(null, $_POST['nomePerfil']));
        if ($mensagem == "Perfil criado") {
            $novoPerfil = encontraPerfil($_POST['nomePerfil']);
            $marcadas = isset($_POST['permissoes']) ? $_POST['permissoes'] : array();
            gravarPermissoesPerfil($novoPerfil->getIdPerfil(), $marcadas);
        }
    } else {
        $mensagem = "Escreva o nome do perfil";
    }
}

// Editar um perfil (nome + permissoes)
if (isset($_POST['actualizarPerfil'])) {
    $marcadas = isset($_POST['permissoes']) ? $_POST['permissoes'] : array();
    $editado = encontraPerfilPorId($_POST['idPerfil']);
    $nomeNovo = trim($_POST['nomePerfil']);

    if (!$editado) {
        $mensagem = "Perfil nao encontrado";
    } else if ($nomeNovo == '') {
        $mensagem = "Escreva o nome do perfil";
    } else {
        $eProprio = ($editado->getNomePerfil() == $perfil || $editado->getIdPerfil() == $perfil);

        // O proprio perfil nao pode perder 'gerir_utilizador' (ficava sem acesso a esta tela)
        $retiraAcesso = false;
        foreach ($permissoes as $permissao) {
            if ($permissao['chave'] == 'gerir_utilizador' && !in_array($permissao['codigoPermissao'], $marcadas) && $eProprio) {
                $retiraAcesso = true;
            }
        }

        if ($retiraAcesso) {
            $mensagem = "Nao pode retirar a permissao Gerir utilizador ao seu proprio perfil";
        } else {
            $mensagem = editarPerfil(new Perfil($editado->getIdPerfil(), $nomeNovo));
            if ($mensagem == "Perfil actualizado") {
                gravarPermissoesPerfil($editado->getIdPerfil(), $marcadas);
                if ($eProprio && $editado->getNomePerfil() == $perfil) {
                    $_SESSION['perfil'] = $nomeNovo;
                    $perfil = $nomeNovo;
                }
            }
        }
    }
}

// Remover um perfil
if (isset($_POST['removerPerfil'])) {
    $removido = encontraPerfilPorId($_POST['idPerfil']);
    if (!$removido) {
        $mensagem = "Perfil nao encontrado";
    } else if ($removido->getNomePerfil() == $perfil || $removido->getIdPerfil() == $perfil) {
        $mensagem = "Nao pode remover o seu proprio perfil";
    } else {
        $mensagem = removerPerfil($removido->getIdPerfil());
    }
}

$perfis = listarPerfil();

// Nome da permissao como aparece na tela: gerir_log -> Gerir log
function nomePermissao($chave)
{
    return ucfirst(str_replace('_', ' ', $chave));
}
?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>CONFIGURAR PERFIL</title>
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
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="cadastarUtilizadores.php"><span></span>UTILIZADORES</a>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white active bg-primary text-white" href="Perfil.php"><span></span>Configurar Perfil</a>
            <?php } ?>

            <?php if (temPermissao('gerir_log')) { ?>
                <a class="nav-link d-flex align-items-center gap-2 px-4 small py-2 border-start border-3 border-white border-opacity-0 text-white opacity-75" href="ListarLog.php"><span></span>Log</a>
            <?php } ?>
        </nav>


        <div class="m-3">
            <p class="mb-0">Olá, <?= $nome ?>!</p>
            <p class="mb-0">Perfil: <?= $perfil ?></p>
        </div>
        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="alterarSenha.php">Alterar Senha</a>
        <a class="nav-link d-flex align-items-center gap-2 px-4 small mt-2 pt-3 border-top border-white border-opacity-10 text-white opacity-75" href="logout.php">Log out</a>
    </div>

    <div class="col-10 offset-2 min-vh-100 d-flex flex-column px-5 pt-5 pb-5 bg-white bg-fundo">

        <div class="sticky-top bg-white bg-opacity-75 pt-1 mb-4">
            <div class="nav nav-underline border-bottom border-2 col-xl-10 mx-auto">
                <div class="nav-link px-1 py-2 small active fw-bold text-success">CONFIGURACAO DE PERFIL</div>
            </div>
        </div>

        <div class="d-flex justify-content-center w-100">
            <div class="card col-12 col-xl-10 mx-auto bg-white bg-opacity-25 border-white border-opacity-50 shadow px-5 py-4">
                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0"><strong>Novo perfil</strong></h1>
                </div>

             

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label small mb-0"><strong>Nome do perfil</strong></label>
                        <input type="text" name="nomePerfil" class="form-control bg-white bg-opacity-75 py-2" placeholder="Ex.: OPERADOR">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small mb-0">O que este perfil pode fazer</label>
                        <div class="d-flex flex-wrap gap-2 column-gap-4 mt-2">
                            <?php foreach ($permissoes as $permissao) { ?>
                                <label class="d-flex align-items-center gap-2"><input class="form-check-input m-0" type="checkbox" name="permissoes[]" value="<?= $permissao['codigoPermissao'] ?>"> <?= nomePermissao($permissao['chave']) ?></label>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" name="guardar" class="btn btn-verde fw-bold px-4 py-2 text-nowrap">Guardar perfil</button>
                    </div>
                </form>

                <div class="mb-4 pb-3 border-bottom">
                    <h1 class="fs-5 mb-0"><strong>Perfis existentes</strong></h1>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover small mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white fw-normal">Perfil</th>
                                <?php foreach ($permissoes as $permissao) { ?>
                                    <th class="bg-primary text-white fw-normal"><?= nomePermissao($permissao['chave']) ?></th>
                                <?php } ?>
                                <th class="bg-primary text-white fw-normal">Accao</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($perfis as $p) {
                                $marcadas = permissoesDoPerfil($p->getIdPerfil()); ?>
                                <tr>
                                    <td><?= $p->getNomePerfil() ?></td>
                                    <?php foreach ($permissoes as $permissao) { ?>
                                        <td><?= in_array($permissao['codigoPermissao'], $marcadas) ? 'Sim' : 'Nao' ?></td>
                                    <?php } ?>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#editar-<?= $p->getIdPerfil() ?>" data-bs-toggle="modal" class="btn btn-sm btn-atualizar fw-bold">Editar</a>
                                            <a href="#remover-<?= $p->getIdPerfil() ?>" data-bs-toggle="modal" class="btn btn-sm btn-remover fw-bold">Remover</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php foreach ($perfis as $p) {
            $marcadas = permissoesDoPerfil($p->getIdPerfil()); ?>

            <!-- Modal Editar -->
            <div class="modal fade" tabindex="-1" aria-hidden="true" id="editar-<?= $p->getIdPerfil() ?>">
                                <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <h1 class="fs-5 mb-0"><strong>Editar Perfil</strong></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <form method="post">
                        <input type="hidden" name="idPerfil" value="<?= $p->getIdPerfil() ?>">
                        <div class="mb-3">
                            <label class="form-label small mb-0"><strong>Nome do perfil</strong></label>
                            <input type="text" name="nomePerfil" class="form-control bg-white bg-opacity-75 py-2" value="<?= $p->getNomePerfil() ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small mb-0">Editar perfil</label>
                            <div class="d-flex flex-wrap gap-2 column-gap-4 mt-2">
                                <?php foreach ($permissoes as $permissao) { ?>
                                    <label class="d-flex align-items-center gap-2"><input class="form-check-input m-0" type="checkbox" name="permissoes[]" value="<?= $permissao['codigoPermissao'] ?>" <?= in_array($permissao['codigoPermissao'], $marcadas) ? 'checked' : '' ?>> <?= nomePermissao($permissao['chave']) ?></label>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" name="actualizarPerfil" class="btn btn-verde fw-bold px-4 py-2 text-nowrap">Guardar</button>
                        </div>
                    </form>
                </div></div>
            </div>

            <!-- Modal Remover -->
            <div class="modal fade" tabindex="-1" aria-hidden="true" id="remover-<?= $p->getIdPerfil() ?>">
                <!-- -->
                <div class="modal-dialog modal-dialog-centered"><div class="modal-content px-4 py-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <h1 class="fs-5 mb-0"><strong>Remover Perfil</strong></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <form method="post">
                        <input type="hidden" name="idPerfil" value="<?= $p->getIdPerfil() ?>">
                        <p class="form-label small mb-0">Tem a certeza que deseja remover o perfil <strong><?= $p->getNomePerfil() ?></strong>?</p>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="#" data-bs-dismiss="modal" class="btn btn-verde fw-bold px-4 py-2 text-nowrap">Cancelar</a>
                            <button type="submit" name="removerPerfil" class="btn btn-verde fw-bold px-4 py-2 text-nowrap">REMOVER</button>
                        </div>
                    </form>
                </div></div>
            </div>
        <?php } ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Inclusão do jQuery e validações -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../javaScript/validacao.js"></script>

</html>