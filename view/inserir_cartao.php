<!doctype html>
<html lang="pt-br">
<head>
    <title>Cadastro de Cartão</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/cartao_ins.css">
</head>
<body class="bg-light">
    <?php
        include 'menu.php';
        // Exibe mensagem de erro se o número do cartão for inválido no servidor
        if (isset($_GET['msg']) && $_GET['msg'] === 'erro_num_cartao') {
            global $objController;
            $objController->mostrarMensagem("O número do cartão deve ter 16 dígitos.");
        }
    ?>
    <div class="main-content cartao-content">
        <div class="container form-container cartao-form">
            <div class="card cartao-card">
                <div class="card-header cartao-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-credit-card-2-front icon-gold"></i>
                        <span class="title-gold">Cadastro de Cartão</span>
                    </h4>
                </div>

                <form method="post" action="index.php">
                    <div class="form-content cartao-content-box">
                        <h5 class="section-title cartao-section">Informações do Cartão</h5>

                        <div class="mb-3">
                            <?php $this->selectBandeira(); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label cartao-label required-label">Nome do Cartão</label>
                            <input type="text" required name="nome_cartao" class="form-control cartao-input"
                                   placeholder="Digite o nome do cartão...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label cartao-label required-label">Número do Cartão</label>
                            <input type="text" required name="num_cartao" id="num_cartao" class="form-control cartao-input"
                                   placeholder="XXXX XXXX XXXX XXXX" maxlength="19">
                        </div>

                        <div class="required-note mt-3">
                            Os campos com * são obrigatórios.
                        </div>

                        <div class="text-center mt-4">
                            <button type="reset" class="btn btn-outline-secondary cartao-outline btn-action cartao-btn">
                                <i class="bi bi-eraser"></i> Limpar
                            </button>
                            <button type="submit" name="inserir_cartao" class="btn btn-save cartao-save btn-action cartao-btn">
                                <i class="bi bi-check-circle"></i> Salvar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const cartaoInput = document.getElementById('num_cartao');

        if (cartaoInput) {
            cartaoInput.addEventListener('input', function(e) {
                // Remove todos os caracteres não numéricos e limita a 16 dígitos
                let value = e.target.value.replace(/\D/g, '').substring(0, 16);

                // Adiciona um espaço a cada 4 dígitos
                // Ex: 1234567890123456 -> 1234 5678 9012 3456
                let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 ');

                // Atualiza o valor do campo
                e.target.value = formattedValue;
            });
        }
    });
    </script>
</body>
</html>
