<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SFP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/login.css?v=1.1" rel="stylesheet">
</head>

<body>
    <div class="card">
        <div class="card-body">
            <div class="login-row">
                <div class="login-image">
                    <img src="imagens/logo.png" alt="Finanças" style="max-width: 80%; height: auto;">
                </div>
                <div class="login-form-container">

                    <?php
                        global $mensagem, $objController;
                        if (! empty($mensagem)) {
                            $objController->mostrarMensagem($mensagem);
                        }
                    ?>

                    <div class="login-title">
                        <h3>Login</h3>
                        <p>Faça login para acessar.</p>
                    </div>

                    <form action="index.php" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu e-mail" required>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-login">
                            <i class="bi bi-box-arrow-right"></i> Acessar

                        </button>
                        <!-- descomentar a linha abaixo e comentar a próxima para desabilitar "Esqueceu sua senha?" e Cadastrar usuário, fazer o inverso para habilitar -->
                        <!-- <div class="login-footer" style="pointer-events: none; opacity: 0.5;"> -->
                        <div class="login-footer">
                            <a href="index.php?pagina=recuperar_senha">Esqueceu sua senha?</a>
                            <br>
                            <a href="index.php?pagina=inserir_usuario">Cadastrar usuário?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
