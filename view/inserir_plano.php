<!doctype html>
<html lang="pt-br">
<head>
    <title>Cadastro de Plano de Contas</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/plano_ins.css">
</head>
<body class="bg-light plano-page inserir-plano">
    <?php include 'menu.php'; ?>
    <div class="main-content plano-main">
        <div class="container form-container plano-form">
            <div class="card plano-card">
                <div class="card-header plano-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-list-check icon-gold"></i>
                        <span class="title-gold">Cadastro de Plano de Contas</span>
                    </h4>
                </div>

                <form method="post" action="index.php">
                    <div class="form-content plano-content-box">
                        <h5 class="section-title plano-section">Informações do Plano de Contas</h5>

                        <div class="mb-3">
                            <label class="form-label plano-label required-label">Descrição do Plano</label>
                            <input type="text" required name="desc_plano" class="form-control plano-input"
                                   placeholder="Digite a descrição do plano...">
                        </div>

                        <div class="required-note mt-3">
                            Os campos com * são obrigatórios.
                        </div>

                        <div class="text-center mt-4">
                            <button type="reset" class="btn btn-outline-secondary plano-outline btn-action plano-btn">
                                <i class="bi bi-eraser"></i> Limpar
                            </button>
                            <button type="submit" name="inserir_plano" class="btn btn-save plano-save btn-action plano-btn">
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
