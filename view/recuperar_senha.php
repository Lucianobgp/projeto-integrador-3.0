<?php
    global $mensagem;
    $mensagemModal = ! empty($mensagem) ? $mensagem : null;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Senha - SFP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css?v=1.1">
</head>

<body>
    <div class="card">
        <div class="card-body">
            <div class="login-row">
                <div class="login-image">
                    <img src="imagens/logo.png" alt="Finanças" style="max-width: 80%; height: auto;">
                </div>
                <div class="login-form-container">

                    <div class="login-title">
                        <h3>Recuperar Senha</h3>
                        <p>Digite seu e-mail cadastrado, que enviaremos um link para redefinição da senha.</p>
                    </div>

                    <form action="index.php" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu e-mail" required>
                        </div>
                        <button class="btn btn-login" name="recuperar_senha" type="submit">
                            <i class="bi bi-send-fill"></i> Enviar Link
                        </button>
                        <div class="login-footer">
                            <a href="index.php?pagina=login">Já tem uma conta?</a>
                            <br>
                            <a href="index.php?pagina=inserir_usuario">Cadastrar usuário?</a>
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
                    <?php echo htmlspecialchars($mensagemModal)?>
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

        <!-- Corrige tela travada após fechar modal -->
    <script>
    document.addEventListener('hidden.bs.modal', function () {
        // Remove qualquer backdrop remanescente (fundo escuro)
        document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
        // Garante que o body volte ao normal
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
    });
    </script>

</body>

</html>
