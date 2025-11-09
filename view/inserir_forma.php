<!doctype html>
<html lang="pt-br">
<head>
    <title>Cadastro de Forma de Rec/Pag</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/forma_ins.css">
</head>
<body class="bg-light forma-page">
    <?php include 'menu.php'; ?>
    <div class="main-content forma-main">
        <div class="container form-container forma-form">
            <div class="card forma-card">
                <div class="card-header forma-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-cash-stack icon-gold"></i>
                        <span class="title-gold">Cadastro de Forma de Rec/Pag</span>
                    </h4>
                </div>

                <form method="post" action="index.php">
                    <div class="form-content forma-content-box">
                        <h5 class="section-title forma-section">Informações da Forma de Recebimentos e Pagamentos</h5>

                        <div class="mb-3">
                            <label class="form-label forma-label required-label">Descrição</label>
                            <input type="text" required name="desc_forma" class="form-control forma-input"
                                   placeholder="Digite a descrição da forma de pagamento...">
                        </div>

                        <div class="required-note mt-3">
                            Os campos com * são obrigatórios.
                        </div>

                        <div class="text-center mt-4">
                            <button type="reset" class="btn btn-outline-secondary forma-outline btn-action forma-btn">
                                <i class="bi bi-eraser"></i> Limpar
                            </button>
                            <button type="submit" name="inserir_forma" class="btn btn-save forma-save btn-action forma-btn">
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
