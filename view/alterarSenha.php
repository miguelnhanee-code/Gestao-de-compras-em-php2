<?php
include_once(__DIR__ . "/../controller/utilizadorController.php");

$erro = "";

if (isset($_POST['entrar'])) {
    $email = $_POST['email'] ?? '';
    $senhaAntiga = $_POST['senha_antiga'] ?? '';
    $novaSenha = $_POST['nova_senha'] ?? '';
    $confirmaSenha = $_POST['confirma_senha'] ?? '';

    if (!verificarEmail($email)) {
        $erro = "Email incorreto.";
    } elseif (!verificarSenhaAntiga($email, $senhaAntiga)) {
        $erro = "Senha antiga incorreta.";
    } elseif ($novaSenha !== $confirmaSenha) {
        $erro = "As senhas não são iguais.";
    } elseif ($novaSenha === '12345678') {
    $erro = "Escolha uma senha diferente da senha padrao.";
    } else {
        alterarSenha($email, $novaSenha);
        header("Location: Login.php");
        exit;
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
    <title>ALTERAR SENHA</title>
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
                <h2 class="fs-3 mb-2">Alterar senha</h2>
                <p class="small text-secondary mb-4">Introduza uma nova senha para aceder ao sistema.</p>

                <?php if ($erro !== "") {
                    echo "<p>" . htmlspecialchars($erro) . "</p>";
                } ?>

                <label class="form-label small mb-1" for="usuario">Email</label>
                <input class="form-control py-2 mb-3" type="email" name="email" placeholder="Email de utilizador" required>

                <label class="form-label small mb-1" for="senha">Atiga Palavra-passe</label>
                <input class="form-control py-2 mb-3" type="text" name="senha_antiga" placeholder="Senha antiga" required>

                <label class="form-label small mb-1" for="senha">NOVA Palavra-passe</label>
                <input class="form-control py-2 mb-3" type="password" name="nova_senha" placeholder="••••••••" required>

                <label class="form-label small mb-1" for="senha">Confirma nova Palavra-passe</label>
                <input class="form-control py-2 mb-3" type="password" name="confirma_senha" placeholder="••••••••" required>

                <button class="btn btn-verde fw-bold px-4 py-2 mb-3" type="submit" name="entrar">Entrar</button>
            </form>
        </div>

    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../javaScript/validacao.js"></script>
</body>

</html>