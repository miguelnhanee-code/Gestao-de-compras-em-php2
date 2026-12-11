<?php
// session_start();
include_once(__DIR__ . "/../controller/controllerLogin.php");
include_once(__DIR__ . "/../controller/controllerLogin.php");

// if(!$sessao->esta_logado()){
//     header("Location : Dashboard.php");
//     exit;
// }

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Ao abrir a tela de login (sem enviar o formulário), termina qualquer sessão ativa
if (!isset($_POST['entrar'])) {
    $sessao->logout();
    session_destroy();
}

if (isset($_POST['entrar'])) {
    if (!empty($_POST['email']) && !empty($_POST['senha'])) {

            if (usaSenhaPadrao($_POST['email'], $_POST['senha'])) { 
            $_SESSION['email_trocar_senha'] = $_POST['email'];
            header("Location: alterarSenha.php");
            exit;
        }
        login($_POST['email'], $_POST['senha']);
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/tema-bootstrap.css" rel="stylesheet">
    <title>Log in</title>
</head>

<body>
    <div class="d-flex min-vh-100">

        <div class="col-5 d-flex flex-column justify-content-between p-5 text-white bg-verde-escuro">
            <div class="d-flex align-items-center gap-3 fw-bold lh-sm">
                <img src="img/logo.png" alt="Logo" class="w-auto" height="64">
                <span>SISTEMA DE<br>GESTÃO DE COMPRAS</span>
            </div>

            <div>
                <h1 class="display-6 fw-bold mb-3">Controle as suas compras num só lugar.</h1>
                <p>Produtos, fornecedores, clientes, caixa e envios, tudo integrado.</p>
            </div>

            <small></small>
        </div>

        <div class="d-flex flex-fill align-items-center justify-content-center p-4">
            <form class="w-50 d-flex flex-column" method="post">
                <h2 class="fs-3 mb-2">Entrar</h2>
                <p class="small text-secondary mb-4">Introduza as suas credenciais para aceder ao sistema.</p>

                <label class="form-label small mb-1" for="usuario">Email</label>
                <input class="form-control py-2 mb-3" type="email" name="email" placeholder="Email de utilizador" required>

                <label class="form-label small mb-1" for="senha">Palavra-passe</label>
                <input class="form-control py-2 mb-3" type="password" name="senha" placeholder="••••••••" required>

                <button class="btn btn-verde fw-bold px-4 py-2 mb-3" type="submit" name="entrar">Entrar</button>
                <!-- <a href="#">Esqueceu a palavra-passe?</a> -->
            </form>
        </div>

    </div>
</body>
    <!-- Inclusão do jQuery e validações -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- <script src="../javaScript/validacao.js"></script> -->

</html>