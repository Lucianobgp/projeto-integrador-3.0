<?php
    global $mensagem;
    $mensagemModal = ! empty($mensagem) ? $mensagem : null;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar Usuário - SFP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css?v=1.2">
</head>

<body>
    <div class="card">
        <div class="card-body">
            <div class="login-row">
                <div class="login-image">
                    <img src="imagens/logo.png" alt="Finanças">
                </div>
                <div class="login-form-container">

                    <div class="login-title">
                        <h3>Cadastrar Usuário</h3>
                        <p>Cadastrar um novo usuário para acessar o sistema.</p>
                    </div>

                    <form method="post" action="index.php">
                        <div class="mb-3">
                            <label for="nome_usuario" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome_usuario" name="nome_usuario" placeholder="Digite seu nome" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu e-mail" required>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" required>
                        </div>

                        <div class="mb-3">
                            <label for="confirma_senha" class="form-label">Confirmar Senha</label>
                            <input type="password" class="form-control" id="confirma_senha" name="confirma_senha" placeholder="Confirme sua senha" required>
                        </div>

                        <button type="submit" name="inserir_usuario" class="btn btn-login d-flex align-items-center justify-content-center">
                            <i class="bi bi-check-circle-fill me-2"></i>Cadastrar
                        </button>

                        <div class="login-footer">
                            <a href="index.php?pagina=login">Já tem uma conta?</a>
                            <br>
                            <a href="index.php?pagina=recuperar_senha">Esqueceu sua senha?</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <?php if ($mensagemModal): ?>
    <!-- Modal de mensagem -->
    <div class="modal fade" id="mensagem" tabindex="-1" aria-labelledby="mensagemLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mensagemLabel">Informação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <?php echo htmlspecialchars($mensagemModal) ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Fechar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    window.addEventListener("load", function() {
        var modalEl = document.getElementById("mensagem");
        var modal = new bootstrap.Modal(modalEl);
        modal.show();
    });
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
