<!doctype html>
<html lang="pt-br">
<head>
    <title>Cadastro de Bandeira</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/bandeira_ins.css">
</head>
<body class="bg-light">
    <?php include 'menu.php'; ?>
    <div class="main-content">
        <div class="container form-container">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-credit-card-2-front" style="color: #ffd700;"></i>
                        <span style="color: #ffd700; font-weight: bold;">Cadastro de Bandeira</span>
                    </h4>
                </div>

                <form method="post" action="index.php">
                    <div class="form-content">
                        <h5 class="section-title">Informações da Bandeira</h5>

                        <div class="mb-3">
                            <label class="form-label required-label">Nome da Bandeira</label>
                            <input type="text" required name="nome_band" class="form-control"
                                   placeholder="Digite o nome da bandeira...">
                        </div>

                        <div class="required-note mt-3">
                            Os campos com * são obrigatórios.
                        </div>

                        <div class="text-center mt-4">
                            <button type="reset" class="btn btn-outline-secondary btn-action">
                                <i class="bi bi-eraser"></i> Limpar
                            </button>
                            <button type="submit" name="inserir_bandeira" class="btn btn-save btn-action">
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
