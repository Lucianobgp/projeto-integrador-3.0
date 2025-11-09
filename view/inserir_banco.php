<!doctype html>
<html lang="pt-br">
<head>
    <title>Cadastro de Banco</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap e ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS externo -->
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/banco_ins.css">
</head>

<body>
    <?php include 'menu.php'; ?>
    <div class="main-content">
        <div class="container form-container">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-bank" style="color: #ffd700;"></i>
                        <span style="color: #ffd700; font-weight: bold;">Cadastro de Banco</span>
                    </h4>
                </div>

                <form method="post" action="index.php">
                    <div class="form-content">
                        <h5 class="section-title">Informações do Banco</h5>

                        <div class="mb-3">
                            <label class="form-label required-label">Nome do Banco</label>
                            <input type="text" required name="nome_banco" class="form-control"
                                   placeholder="Digite o nome do banco...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label required-label">Número da Agência</label>
                            <input type="text" required name="num_agencia" class="form-control"
                                   placeholder="Digite o número da agência...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label required-label">Número da Conta</label>
                            <input type="text" required name="num_conta" class="form-control"
                                   placeholder="Digite o número da conta...">
                        </div>

                        <div class="required-note mt-3">
                            Os campos com * são obrigatórios.
                        </div>

                        <div class="text-center mt-4">
                            <button type="reset" class="btn btn-outline-secondary btn-action">
                                <i class="bi bi-eraser"></i> Limpar
                            </button>
                            <button type="submit" name="inserir_banco" class="btn btn-save btn-action">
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
