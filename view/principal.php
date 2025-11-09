<?php
    require_once __DIR__ . '/../controller/Controller.class.php';
    require_once __DIR__ . '/../model/Lancamento.class.php';

    // Verifica usuário logado
    $id_usuario = $_SESSION['id_cad_usuario'] ?? null;
    if (! $id_usuario) {
        header('Location: index.php?pagina=login');
        exit;
    }

    // Instâncias
    $controller = new Controller();
    $lancamento = new Lancamento();

    // Filtros de ano/mês
    $anoSelecionado = $_GET['ano'] ?? date('Y');
    $mesSelecionado = $_GET['mes'] ?? date('n');

    // Buscar anos disponíveis
    $anosDisponiveis = $lancamento->getAnosExistentes($id_usuario);

    // Criar array de meses disponíveis por ano
    $mesesDisponiveisPorAno = [];
    foreach ($anosDisponiveis as $ano) {
        $mesesDisponiveisPorAno[$ano] = array_keys($lancamento->getMesesExistentes($ano, $id_usuario));
    }

    // Recebimentos e pagamentos
    $recebimentosPorAno = $lancamento->getReceitasPorMesAno($anoSelecionado, null, $id_usuario);
    $pagamentosPorAno   = $lancamento->getDespesasPorMesAno($anoSelecionado, null, $id_usuario);

    $recebimentosGrafico = array_fill(0, 12, 0);
    $pagamentosGrafico   = array_fill(0, 12, 0);

    if ($recebimentosPorAno) {
        foreach ($recebimentosPorAno as $item) {
            $recebimentosGrafico[$item->mes - 1] = (float) $item->total;
        }
    }

    if ($pagamentosPorAno) {
        foreach ($pagamentosPorAno as $item) {
            $pagamentosGrafico[$item->mes - 1] = (float) $item->total;
        }
    }

    // Saldo Acumulado
    $saldoAcumulado = [];
    $saldo          = 0;
    for ($i = 0; $i < 12; $i++) {
        $saldo += $recebimentosGrafico[$i] - $pagamentosGrafico[$i];
        $saldoAcumulado[] = $saldo;
    }

    // Composição de pagamentos
    $composicaoPagamentos = $lancamento->getComposicaoDespesas($anoSelecionado, $mesSelecionado, $id_usuario);
    $categoriasPagamentos = array_map(fn($item) => $item->categoria, $composicaoPagamentos);
    $valoresPagamentos    = array_map(fn($item) => (float) $item->total, $composicaoPagamentos);

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SFP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/principal.css?v=1.1">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="page-dashboard-container">
    <main class="main-content">
        <div class="card-header text-center" style="background-color: #7c3aed;">
            <h4 class="mb-0">
                <i class="bi bi-speedometer2" style="color: #ffd700;"></i>
                <span style="color: #ffd700; font-weight: bold;">Dashboard</span>
            </h4>
        </div>

        <!-- Filtros -->
        <div class="filtros-container mb-4 p-3 rounded shadow-sm" style="background-color: #f5f5f5;">
            <form method="GET" class="m-0">
                <input type="hidden" name="pagina" value="principal" />
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="ano" class="form-label">Ano:</label>
                        <select name="ano" id="ano" class="form-select form-select-lg">
                            <?php foreach ($anosDisponiveis as $ano): ?>
                                <option value="<?php echo $ano ?>"<?php echo $ano == $anoSelecionado ? 'selected' : '' ?>><?php echo $ano ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="mes" class="form-label">Mês:</label>
                        <select name="mes" id="mes" class="form-select form-select-lg">
                            <?php
                                $mesesAtuais = $mesesDisponiveisPorAno[$anoSelecionado] ?? [];
                                $nomesMeses  = [1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'];
                                foreach ($mesesAtuais as $mes):
                            ?>
                                <option value="<?php echo $mes ?>"<?php echo $mes == $mesSelecionado ? 'selected' : '' ?>>
                                    <?php echo $nomesMeses[$mes] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- CARDS -->
        <div class="row">
            <div class="col-md-4">
                <div class="dashboard-card card--recebimento glass-effect text-center py-4 d-flex align-items-center justify-content-center flex-column">
                    <i class="bi bi-cash-stack fs-1 mb-2" style="color:#0d6efd;"></i>
                    <h5>Recebimentos</h5>
                    <p class="fs-3 fw-bold valor"><?php echo $controller->viewRecebimento($anoSelecionado, $mesSelecionado, $id_usuario) ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card card--pagamento glass-effect text-center py-4 d-flex align-items-center justify-content-center flex-column">
                    <i class="bi bi-credit-card fs-1 mb-2" style="color:#dc3545;"></i>
                    <h5>Pagamentos</h5>
                    <p class="fs-3 fw-bold valor"><?php echo $controller->viewPagamento($anoSelecionado, $mesSelecionado, $id_usuario) ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card card--saldo glass-effect text-center py-4 d-flex align-items-center justify-content-center flex-column">
                    <i class="bi bi-wallet2 fs-1 mb-2" style="color:#198754;"></i>
                    <h5>Saldo</h5>
                    <p class="fs-3 fw-bold valor"><?php echo $controller->viewSaldo($anoSelecionado, $mesSelecionado, $id_usuario) ?></p>
                </div>
            </div>
        </div>

        <!-- GRÁFICOS -->
        <div class="row mt-4">
            <div class="col-lg-6 d-flex flex-column gap-3">
                <div class="dashboard-card grafico-card">
                    <canvas id="graficoFinanceiro"></canvas>
                </div>
                <div class="dashboard-card grafico-card">
                    <canvas id="graficoSaldoAcumulado"></canvas>
                </div>
            </div>

            <div class="col-lg-6 d-flex align-items-stretch justify-content-center grafico-direita">
                <div class="dashboard-card glass-effect text-center w-100" style="max-width:700px;">
                    <canvas id="graficoComposicaoPagamentos"></canvas>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Meses disponíveis por ano (PHP -> JS)
    const mesesDisponiveisPorAno =                                                                                                       <?php echo json_encode($mesesDisponiveisPorAno); ?>;
    const nomesMeses = {
    1: 'Janeiro', 2: 'Fevereiro', 3: 'Março', 4: 'Abril',
    5: 'Maio', 6: 'Junho', 7: 'Julho', 8: 'Agosto',
    9: 'Setembro', 10: 'Outubro', 11: 'Novembro', 12: 'Dezembro'
};

    const selectAno = document.getElementById('ano');
    const selectMes = document.getElementById('mes');
    const form = selectAno.closest('form');

    const atualizarMeses = (ano) => {
        selectMes.innerHTML = '';
        (mesesDisponiveisPorAno[ano] || []).forEach(m => {
            const option = document.createElement('option');
            option.value = m;
            option.textContent = nomesMeses[m];
            selectMes.appendChild(option);
        });
        if(selectMes.options.length > 0) selectMes.value = selectMes.options[0].value;
    };

    selectAno.addEventListener('change', () => {
        atualizarMeses(selectAno.value);
        form.submit();
    });
    selectMes.addEventListener('change', () => form.submit());
});

// Dados dos gráficos
const meses = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'];
const recebimentos =                                                             <?php echo json_encode($recebimentosGrafico) ?>;
const pagamentos =                                                       <?php echo json_encode($pagamentosGrafico) ?>;
const saldoAcumulado =                                                                   <?php echo json_encode($saldoAcumulado) ?>;
const categoriasPagamentos =                                                                                     <?php echo json_encode($categoriasPagamentos) ?>;
const valoresPagamentos =                                                                            <?php echo json_encode($valoresPagamentos) ?>;

// Plugin para exibir mensagem "Sem dados"
const emptyDataPlugin = {
    id: 'emptyDataPlugin',
    afterDraw: (chart) => {
        const ctx = chart.ctx;
        const datasets = chart.data.datasets || [];
        const isEmpty = datasets.every(ds => ds.data.every(v => !v || v === 0));
        if (isEmpty) {
            const width = chart.width;
            const height = chart.height;
            chart.clear();
            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = '#6c757d';
            ctx.font = `14px system-ui`;
            ctx.fillText(chart.options.plugins.emptyDataMessage || 'Sem dados', width/2, height/2);
            ctx.restore();
        }
    }
};

// Comparativo Recebimentos x Pagamentos
new Chart(document.getElementById('graficoFinanceiro'), {
    type: 'bar',
    data: {
        labels: meses,
        datasets: [
            { label: 'Recebimentos', data: recebimentos, backgroundColor: '#0d6efd' },
            { label: 'Pagamentos', data: pagamentos, backgroundColor: '#dc3545' }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            emptyDataMessage: 'Nenhum recebimento encontrado para o período selecionado.',
            legend: { position: 'top' },
            title: {
                display: true,
                text: `Comparativo Mensal em                                                                                                                                     <?php echo $anoSelecionado ?>`,
                font: { size: 18, weight: 'bold' },
                color: '#5a21a9',
                padding: { top: 10, bottom: 20 }
            }
        },
        scales: { y: { beginAtZero: true } }
    },
    plugins: [emptyDataPlugin]
});

// Saldo Acumulado
new Chart(document.getElementById('graficoSaldoAcumulado'), {
    type: 'line',
    data: {
        labels: meses,
        datasets: [{
            label: 'Saldo Acumulado',
            data: saldoAcumulado,
            fill: true,
            backgroundColor: 'rgba(25, 135, 84, 0.2)',
            borderColor: '#198754',
            tension: 0.4,
            pointBackgroundColor: '#198754',
            pointBorderColor: '#fff',
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            emptyDataMessage: 'Nenhum saldo encontrado para o período selecionado.',
            legend: { position: 'top' },
            title: {
                display: true,
                text: `Saldo Mensal em                                                                                                                   <?php echo $anoSelecionado ?>`,
                font: { size: 18, weight: 'bold' },
                color: '#5a21a9',
                padding: { top: 10, bottom: 20 }
            }
        },
        scales: { y: { beginAtZero: true } }
    },
    plugins: [emptyDataPlugin]
});

// Composição de Pagamentos
new Chart(document.getElementById('graficoComposicaoPagamentos'), {
    type: 'doughnut',
    data: {
        labels: categoriasPagamentos,
        datasets: [{
            data: valoresPagamentos,
            backgroundColor: [
                '#7c3aed','#e53e3e','#38bdf8','#fbbf24','#22c55e','#f472b6',
                '#818cf8','#f59e42','#10b981','#a3e635','#f43f5e','#6366f1'
            ],
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            emptyDataMessage: 'Nenhum pagamento encontrado para o período selecionado.',
            legend: { position: 'bottom' },
            title: {
                display: true,
                text: 'Pagamentos mensais por Plano de Contas',
                font: { size: 18, weight: 'bold' },
                color: '#5a21a9',
                padding: { top: 10, bottom: 20 }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const value = context.parsed || 0;
                        return value.toLocaleString('pt-BR', { style:'currency', currency:'BRL' });
                    }
                }
            },
            datalabels: {
                color: '#fff',
                font: { weight: 'bold', size: 16 },
                formatter: (value, ctx) => {
                    const total = ctx.dataset.data.reduce((a,b)=>a+b,0);
                    return total ? ((value/total)*100).toFixed(1)+'%' : '';
                }
            }
        }
    },
    plugins: [ChartDataLabels, emptyDataPlugin]
});
</script>

</body>
</html>
