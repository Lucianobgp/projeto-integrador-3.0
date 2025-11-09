<!doctype html>
<html lang="pt-br">
<head>
    <title>Alterar Senha</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/alterar_senha.css?v=1.1">
</head>
<body class="bg-light">
    <?php include 'menu.php'; ?>
    <div class="main-content">
        <div class="container form-container">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-key" style="color: #ffd700;"></i>
                        <span style="color: #ffd700; font-weight: bold;">Alterar Senha</span>
                    </h4>
                </div>
                <form method="post" action="index.php">
                    <input type="hidden" name="acao" value="alterar_senha_usuario">

                    <div class="form-content">
                        <?php
                            global $mensagem, $objController;
                            if (! empty($mensagem)):
                                $objController->mostrarMensagem($mensagem);
                            endif;
                        ?>
                        <h5 class="section-title">Segurança</h5>

                        <div class="mb-3">
                            <label for="senha_atual" class="form-label required-label">Senha Atual</label>
                            <input type="password" required name="senha_atual" class="form-control" id="senha_atual" placeholder="Digite sua senha atual...">
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="nova_senha" class="form-label required-label">Nova Senha</label>
                            <input type="password" required name="nova_senha" class="form-control" id="nova_senha" placeholder="Digite a nova senha...">
                        </div>

                        <div class="mb-3">
                            <label for="confirma_senha" class="form-label required-label">Confirmar Nova Senha</label>
                            <input type="password" required name="confirma_senha" class="form-control" id="confirma_senha" placeholder="Confirme a nova senha...">
                        </div>

                        <div class="required-note mt-3">
                            Os campos com * são obrigatórios.
                        </div>

                        <div class="text-center mt-4">
                            <button type="reset" class="btn btn-outline-secondary btn-action">
                                <i class="bi bi-eraser"></i> Limpar
                            </button>
                            <button type="submit" name="alterar_senha" class="btn btn-save btn-action">
                                <i class="bi bi-check-circle"></i> Salvar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>