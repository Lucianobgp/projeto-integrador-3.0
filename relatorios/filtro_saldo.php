<?php
    /**
     * Modal de Filtro de Saldo
     *
     * Este script gera o HTML para um modal que permite ao usuário selecionar
     * um ano e um mês para gerar relatórios de saldo (visual e PDF).
     *
     * NOTA: Este arquivo espera que as variáveis `$anosDisponiveis`, `$anoDefault`,
     * `$mesesDisponiveis` e `$meses` já estejam definidas no escopo em que ele é incluído.
     */
?>
<!-- Modal de Filtro de Saldo -->
<div class="modal fade" id="modalFiltroSaldo" tabindex="-1" aria-labelledby="modalFiltroSaldoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Cabeçalho do Modal -->
            <div class="modal-header" style="background-color: #198754; color: #ffd700;">
                <h5 class="modal-title" id="modalFiltroSaldoLabel">Filtrar Saldo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Corpo do Modal com o formulário de filtro -->
            <div class="modal-body">
                <div class="row g-3">
                    <!-- Campo de Seleção de Ano -->
                    <div class="col-md-6">
                        <label for="modalAnoSaldo" class="form-label">Ano</label>
                        <select id="modalAnoSaldo" class="form-select" required>
                            <?php foreach ($anosDisponiveis as $a): ?>
                                <option value="<?php echo $a ?>"<?php echo $a == $anoDefault ? 'selected' : '' ?>><?php echo $a ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Campo de Seleção de Mês -->
                    <div class="col-md-6">
                        <label for="modalMesSaldo" class="form-label">Mês</label>
                        <select id="modalMesSaldo" class="form-select" required>
                            <?php foreach ($mesesDisponiveis[$anoDefault] ?? [] as $m): ?>
                                <option value="<?php echo $m ?>"<?php echo $m == $mesDefault ? 'selected' : '' ?>><?php echo $meses[$m] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="col-12 text-center mt-4">
                        <button id="btnVerRelatorioSaldo" class="btn btn-success mx-1">
                            <i class="bi bi-table"></i> Visualizar
                        </button>
                        <button id="btnGerarPDFSaldo" class="btn mx-1" style="background-color: #FFD700; color: #198754;">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Adiciona um listener para o select de ano. Quando o ano muda, atualiza as opções do select de mês.
    document.getElementById('modalAnoSaldo').addEventListener('change', () => {
        const ano = document.getElementById('modalAnoSaldo').value;
        const selectMes = document.getElementById('modalMesSaldo');
        selectMes.innerHTML = ''; // Limpa as opções atuais.

        // Itera sobre os meses disponíveis para o ano selecionado e cria as novas opções.
        (mesesDisponiveis[ano] ?? []).forEach(m => {
            const opt = document.createElement('option');
            opt.value = m;
            opt.textContent = meses[m];
            selectMes.appendChild(opt);
        });
        // Pré-seleciona o primeiro mês disponível.
        selectMes.value = mesesDisponiveis[ano][0] ?? '';
    });

    // Evento para o botão "Visualizar", que abre o relatório em uma nova aba.
    document.getElementById('btnVerRelatorioSaldo').onclick = () => {
        const ano = document.getElementById('modalAnoSaldo').value;
        const mes = document.getElementById('modalMesSaldo').value;
        window.open(`relatorios/relatorio_saldo.php?ano=${ano}&mes=${mes}`, '_blank');
    };

    // Evento para o botão "PDF", que abre o gerador de PDF em uma nova aba.
    document.getElementById('btnGerarPDFSaldo').onclick = () => {
        const ano = document.getElementById('modalAnoSaldo').value;
        const mes = document.getElementById('modalMesSaldo').value;
        window.open(`relatorios/gerar_pdf_saldo.php?ano=${ano}&mes=${mes}`, '_blank');
    };
</script>
