<?php
    // consultar_lancamento.php
    require_once __DIR__ . '/../model/Lancamento.class.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    global $resultado_consulta, $objController;

    $id_usuario = $_SESSION['id_cad_usuario'] ?? null;

    // Instância para buscar anos/meses
    $lancamentoModel = new Lancamento();

    // Filtros de ano/mês
    $anoSelecionado = $_GET['ano'] ?? date('Y');
    $mesSelecionado = $_GET['mes'] ?? date('n');

    // Buscar anos e meses disponíveis para os filtros
    $anosDisponiveis        = $lancamentoModel->getAnosExistentes($id_usuario);
    $mesesDisponiveisPorAno = [];
    foreach ($anosDisponiveis as $ano) {
        $mesesDisponiveisPorAno[$ano] = array_keys($lancamentoModel->getMesesExistentes($ano, $id_usuario));
    }

    // ==============================
    // Mostrar mensagem via PRG (Post/Redirect/Get)
    // ==============================
    if (isset($_GET['msg'])) {
        switch ($_GET['msg']) {
            case 'cadastrado':
                $objController->mostrarMensagem("Lançamento cadastrado com sucesso!");
                break;
            case 'alterado':
                $objController->mostrarMensagem("Lançamento alterado com sucesso!");
                break;
            case 'excluido':
                $objController->mostrarMensagem("Lançamento excluído com sucesso!");
                break;

            case 'nenhum_resultado':
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var myModal = new bootstrap.Modal(document.getElementById('modalAvisoConsulta'));
                        myModal.show();
                    });
                </script>";
                break;

            default:
                // opcional: mensagem genérica ou ignorar
                break;
        }
    }

    // Prepara os dados da tabela
    $dados_lanc = is_array($resultado_consulta) ? $resultado_consulta : [];
?>
<!doctype html>
<html lang="pt-br">
<head>
    <title>Consulta de Lançamentos</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP E ICONES -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.min.css">

    <!-- CSS PERSONALIZADO -->
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/lancamento_cns.css">
</head>
<body class="consulta-lancamento">

    <?php include 'menu.php'; ?>

    <div class="main-content consulta-main">
        <div class="content-wrapper consulta-content">
            <div class="card consulta-card">
                <div class="card-header consulta-card-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-list-check"></i>
                        <span>Consulta de Lançamentos</span>
                    </h4>
                </div>

                <!-- FORMULÁRIO DE PESQUISA -->
                <div class="search-box consulta-search-box">
                    <form method="GET" action="index.php" class="row g-3 align-items-end">
                        <input type="hidden" name="pagina" value="consultar_lancamento">
                        <div class="col-md-3">
                            <label for="ano" class="form-label">Ano:</label>
                            <select name="ano" id="ano" class="form-select">
                                <?php foreach ($anosDisponiveis as $ano): ?>
                                    <option value="<?php echo $ano ?>"<?php echo $ano == $anoSelecionado ? 'selected' : '' ?>><?php echo $ano ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="mes" class="form-label">Mês:</label>
                            <select name="mes" id="mes" class="form-select">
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
                        <div class="col-md-6">
                            <label for="pesquisa-lancamento" class="form-label">Pesquisar por texto:</label>
                            <div class="input-group">
                                <input type="text" name="desc_lanc" id="pesquisa-lancamento" class="form-control" placeholder="Descrição, plano, tipo..." value="<?php echo htmlspecialchars($_GET['desc_lanc'] ?? '') ?>">
                                <button type="submit" name="consultar_lancamento" class="btn btn-pesquisar"><i class="bi bi-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- TABELA DE RESULTADOS -->
                <div class="table-responsive consulta-table-responsive">
                    <?php if (count($dados_lanc) > 0): ?>
                        <table id="listar-lancamento" class="table table-striped table-bordered consulta-table" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-center">Tipo</th>
                                    <th class="text-center">Plano</th>
                                    <th class="text-center">Descrição</th>
                                    <th class="text-center">Vencimento</th>
                                    <th class="text-center">Valor</th>
                                    <th class="text-center">Forma</th>
                                    <th class="text-center">Banco</th>
                                    <th class="text-center">Cartão</th>
                                    <th class="text-center">Rec/Pag</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dados_lanc as $lanc): ?>
                                <tr>
                                    <td class="text-center"><?php echo htmlspecialchars($lanc->desc_tipo ?? '') ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($lanc->desc_plano ?? '') ?></td>
                                    <td class="text-start"><?php echo htmlspecialchars($lanc->desc_lanc ?? '') ?></td>
                                    <td class="text-center"><?php echo $this->dataBrasil($lanc->data_venc) ?></td>
                                    <td class="text-center                                                                                                                                                                                                                                                                                                   <?php echo($lanc->desc_tipo == 'RECEBIMENTO') ? 'consulta-value-positive' : 'consulta-value-negative' ?>">
                                        <?php echo $this->moedaBrasil($lanc->valor_lanc) ?>
                                    </td>
                                    <td class="text-center"><?php echo htmlspecialchars($lanc->desc_forma ?? '') ?></td>
                                    <td class="text-center">
                                        <span class="<?php echo empty($lanc->nome_banco) ? 'consulta-status-vazio' : 'consulta-status-preenchido'; ?>">
                                            <?php echo htmlspecialchars($lanc->nome_banco ?: 'NÃO INFORMADO'); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="<?php echo empty($lanc->nome_cartao) ? 'consulta-status-vazio' : 'consulta-status-preenchido'; ?>">
                                            <?php echo htmlspecialchars($lanc->nome_cartao ?: 'NÃO INFORMADO'); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="<?php echo empty($lanc->data_rec_pag) ? 'consulta-status-vazio' : 'consulta-status-preenchido'; ?>">
                                            <?php echo empty($lanc->data_rec_pag) ? 'NÃO INFORMADO' : $this->dataBrasil($lanc->data_rec_pag) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-primary btn-action consulta-btn-action"
                                                data-bs-toggle="modal"
                                                data-bs-target="#alterar_lancamento<?php echo $lanc->id_lanc ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-action consulta-btn-action"
                                                data-bs-toggle="modal"
                                                data-bs-target="#excluir_lancamento<?php echo $lanc->id_lanc ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <?php
                                    // Modais de alterar e excluir
                                    $objController->modal_alterar_lancamento(
                                        $lanc->id_lanc,
                                        $lanc->id_cad_tipo,
                                        $lanc->id_cad_plano,
                                        $lanc->desc_lanc,
                                        $lanc->data_venc,
                                        $lanc->valor_lanc,
                                        $lanc->id_cad_forma,
                                        $lanc->id_cad_banco,
                                        $lanc->id_cad_cartao,
                                        $lanc->data_rec_pag
                                    );
                                    $objController->modal_excluir_lancamento($lanc->id_lanc, $lanc->desc_lanc);
                                ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert text-center mx-3 mt-2" style="background-color: #7c3aed; color: #ffd700;">Nenhum lançamento encontrado. Refine sua busca ou <a href="index.php?pagina=inserir_lancamento" class="alert-link" style="color: #fff; text-decoration: underline;">adicione um novo lançamento</a>.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.min.js"></script>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const mesesDisponiveisPorAno =                                       <?php echo json_encode($mesesDisponiveisPorAno); ?>;
        const nomesMeses = {
            1: 'Janeiro', 2: 'Fevereiro', 3: 'Março', 4: 'Abril', 5: 'Maio', 6: 'Junho',
            7: 'Julho', 8: 'Agosto', 9: 'Setembro', 10: 'Outubro', 11: 'Novembro', 12: 'Dezembro'
        };

        const selectAno = document.getElementById('ano');
        const selectMes = document.getElementById('mes');
        const form = selectAno.closest('form');

        const atualizarMeses = (ano) => {
            const mesAtualSelecionado = selectMes.value;
            selectMes.innerHTML = '';
            (mesesDisponiveisPorAno[ano] || []).forEach(m => {
                const option = document.createElement('option');
                option.value = m;
                option.textContent = nomesMeses[m];
                selectMes.appendChild(option);
            });
        };

        selectAno.addEventListener('change', () => {
            atualizarMeses(selectAno.value);
            form.submit();
        });
        selectMes.addEventListener('change', () => form.submit());
    });

    $(document).ready(function() {
        if ($('#listar-lancamento').length && $('#listar-lancamento tbody tr').length > 0) {
            var tabela = $('#listar-lancamento').DataTable({
                lengthMenu: [5, 10],
                pageLength: 5,
                order: [],
                dom: 't<"bottom"ip>',
                language: {
                    emptyTable: "Nenhum registro encontrado",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros no total)",
                    lengthMenu: "Exibir _MENU_ resultados por página",
                    paginate: { next: "Próximo", previous: "Anterior" }
                }
            });

            // Adiciona o filtro em tempo real para o campo de texto
            $('#pesquisa-lancamento').on('keyup', function() {
                tabela.search(this.value).draw();
            });

        }
    });
    </script>

</body>
</html>
