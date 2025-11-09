<!doctype html>
<html lang="pt-br">
<head>
    <title>Lançamentos Financeiros</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/lancamento_ins.css">
</head>
<body class="bg-light">
    <?php include 'menu.php'; ?>

    <div class="main-content">
        <div class="container form-container">
            <div class="card">
                <div class="card-header text-center header-lancamento">
                    <h4 class="mb-0">
                        <i class="bi bi-journal-plus icon-lancamento"></i>
                        <span class="titulo-lancamento">Novo Lançamento</span>
                    </h4>
                </div>

                <form method="post" action="index.php">
                    <div class="form-content">
                        <h5 class="section-title">Informações do Lançamento</h5>

                        <div class="form-columns">
                            <div class="form-column">
                                <div class="mb-3">
                                    <label class="form-label required-label">Tipo:</label>
                                    <?php $this->selectTipo(); ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label required-label">Plano de Contas:</label>
                                    <?php $this->selectPlano(); ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label required-label">Descrição do lançamento:</label>
                                    <input type="text" required name="desc_lanc" class="form-control" placeholder="Digite a descrição...">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label required-label">Data de vencimento:</label>
                                    <input type="date" required name="data_venc" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label required-label">Valor:</label>
                                    <input type="text" required name="valor_lanc" id="valor-lancamento" class="form-control" value="0.00">
                                </div>
                            </div>

                            <div class="form-column">
                                <div class="mb-3">
                                    <label class="form-label required-label">Forma de Rec./Pag.</label>
                                    <?php $this->selectForma(); ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Banco:</label>
                                    <?php $this->selectBanco(); ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Cartão:</label>
                                    <?php $this->selectCartao(); ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Data de Rec./Pag.</label>
                                    <input type="date" name="data_rec_pag" class="form-control">
                                </div>

                                <div class="required-note">
                                    Os campos com * são obrigatórios.
                                </div>

                                <div class="text-center mt-4">
                                    <button type="reset" class="btn btn-outline-secondary btn-action">
                                        <i class="bi bi-eraser"></i> Limpar
                                    </button>
                                    <button type="submit" name="inserir_lancamento" class="btn btn-save btn-action">
                                        <i class="bi bi-check-circle"></i> Salvar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Substitua o bloco <script> do seu arquivo por este -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputValor = document.getElementById('valor-lancamento');
    const form = document.querySelector('form');

    // Converte uma string qualquer para número (float) interpretando separadores brasileiros/usuais
    function parseValorInput(str) {
        if (str === null || str === undefined) return 0;
        let s = String(str).trim();

        if (s === '') return 0;

        // remove espaços e caracteres indesejados (mantém dígitos, ponto e vírgula)
        s = s.replace(/\s/g, '').replace(/[^0-9\.,]/g, '');

        const hasDot = s.indexOf('.') !== -1;
        const hasComma = s.indexOf(',') !== -1;

        if (hasDot && hasComma) {
            // ex: "1.234,56" ou "1,234.56" — determinar qual é decimal pelo último separador
            const lastDot = s.lastIndexOf('.');
            const lastComma = s.lastIndexOf(',');
            const decimalSep = lastComma > lastDot ? ',' : '.';
            const thousandSep = decimalSep === ',' ? '.' : ',';
            s = s.split(thousandSep).join(''); // remove separador de milhares
            s = s.replace(decimalSep, '.');     // coloca ponto decimal
        } else if (hasComma && !hasDot) {
            // ex: "1234,56" -> vírgula é decimal
            s = s.replace(/\./g, ''); // remove possíveis pontos (por precaução)
            s = s.replace(',', '.');
        } else if (hasDot && !hasComma) {
            // ex: "1234.56" ou "1.234.56" (caso raro) -> considerar último ponto como decimal
            const parts = s.split('.');
            if (parts.length > 1) {
                const decimals = parts.pop();
                s = parts.join('') + '.' + decimals; // junta todos os anteriores (milhares) e usa último como decimal
            }
        } else {
            // só dígitos: ok
        }

        const num = parseFloat(s);
        return isNaN(num) ? 0 : num;
    }

    // Formata número para BRL (R$ 1.234,56)
    function formatBRLFromNumber(n) {
        return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(n);
    }

    if (!inputValor) return;

    // Inicializa: se houver valor padrão, formatar para BRL
    const inicial = inputValor.value || '';
    const numInicial = parseValorInput(inicial);
    inputValor.value = formatBRLFromNumber(numInicial);

    // Ao focar: mostrar número em formato simples para editar (ex: 1234.56)
    inputValor.addEventListener('focus', function() {
        const n = parseValorInput(this.value);
        // mostra com 2 casas e ponto decimal, facilitando edição
        this.value = n.toFixed(2);
        // se era zero, limpar para facilitar digitação
        if (this.value === '0.00') this.value = '';
    });

    // Ao sair do campo: formatar para BRL (R$ 1.234,56)
    inputValor.addEventListener('blur', function() {
        const n = parseValorInput(this.value);
        this.value = formatBRLFromNumber(n);
    });

    // Antes de enviar o form: garantir que o valor enviado seja "1234.56"
form.addEventListener('submit', function(e) {
    if (!inputValor) return;
    let val = inputValor.value.replace(/[^\d\.,-]/g, ''); // remove R$, espaços, etc
    const n = parseValorInput(val);
    inputValor.value = n.toFixed(2); // envia "1234.56" para o PHP
});

});
</script>

</body>
</html>
