<?php
    /**
     * Filtro de Receitas
     *
     * Este script gera a interface de um menu lateral e um modal para filtrar
     * relatórios de receitas por ano e mês. Ele consulta o banco de dados para
     * encontrar os períodos com lançamentos de receita para o usuário logado.
     */

    // =================================================================
    // CONFIGURAÇÕES E BUSCA DE DADOS
    // =================================================================

    // Obtém dados da sessão do usuário logado. Usa o operador de coalescência nula para definir valores padrão.
    $emailLogado = $_SESSION['email'] ?? 'Usuário não logado';
    $idUsuario   = $_SESSION['id_cad_usuario'] ?? null;

    // Inclui e instancia a conexão com o banco de dados.
    include_once __DIR__ . '/../model/Conexao.class.php';
    $con = new Conexao();
    $pdo = $con->conectar();

    // Array para mapear o número do mês ao seu nome em português.
    $meses = [
        1 => 'Janeiro', 2   => 'Fevereiro', 3 => 'Março', 4     => 'Abril',
        5 => 'Maio', 6      => 'Junho', 7     => 'Julho', 8     => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11  => 'Novembro', 12 => 'Dezembro',
    ];

    // Busca os anos e meses distintos onde existem lançamentos de receita (id_cad_tipo = 1) para o usuário.
    $sql = "SELECT DISTINCT YEAR(data_venc) AS ano, MONTH(data_venc) AS mes
        FROM tb_lancamento
        WHERE id_cad_usuario = :idUsuario AND id_cad_tipo = 1
        ORDER BY ano DESC, mes DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':idUsuario', $idUsuario, PDO::PARAM_INT);
    $stmt->execute();
    $disponiveis = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Processa os resultados para criar um array de anos únicos e um array de meses por ano.
    $anosDisponiveis  = array_unique(array_column($disponiveis, 'ano'));
    $mesesDisponiveis = [];
    foreach ($anosDisponiveis as $anoTemp) {
        // Filtra os meses para o ano corrente e os armazena.
        $mesesAno                   = array_column(array_filter($disponiveis, fn($d) => $d['ano'] == $anoTemp), 'mes');
        $mesesDisponiveis[$anoTemp] = $mesesAno;
    }

    // Define o ano e mês padrão para pré-selecionar nos filtros (o mais recente disponível ou o atual).
    $anoDefault = $anosDisponiveis[0] ?? date('Y');
    $mesDefault = $mesesDisponiveis[$anoDefault][0] ?? date('n');
?>

<!-- MENU LATERAL SIMPLIFICADO -->
<nav style="position:fixed; top:0; left:0; width:260px; height:100vh; background:#7c3aed; color:#fff; font-family:'Segoe UI',sans-serif; overflow-y:auto; padding:1rem;">
    <div style="text-align:center; margin-bottom:1rem;">
        <img src="imagens/logo.png" style="max-width:120px; margin-bottom:0.5rem;">
        <div><?php echo htmlspecialchars($emailLogado) ?></div>
    </div>
    <div id="menuReceitas" style="padding:0.75rem; cursor:pointer; border-radius:5px; transition:0.3s;">
        <i class="bi bi-file-earmark-text"></i> Receitas
    </div>
</nav>

<!-- OVERLAY -->
<div id="overlayModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.5); z-index:999;"></div>

<!-- MODAL -->
<div id="modalReceitas" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%);
     width:360px; background:#f8f9fa; border:2px solid #7c3aed; border-radius:12px; z-index:1000; padding:15px; font-family:'Segoe UI',sans-serif;">

    <!-- Cabeçalho do Modal -->
    <div style="background:#7c3aed; color:#fff; border-bottom:2px solid #FFD700; padding:10px 15px; border-radius:10px 10px 0 0;">
        <h5 style="margin:0; font-weight:normal;">Filtrar Receitas</h5>
    </div>

    <!-- Corpo do Modal -->
    <div style="padding:15px;">
        <select id="anoReceitas" style="width:100%; margin-bottom:10px; border:1px solid #7c3aed; color:#4B0082; border-radius:5px; padding:5px;">
            <?php foreach ($anosDisponiveis as $a): ?>
                <option value="<?php echo $a ?>"<?php echo $a == $anoDefault ? 'selected' : '' ?>><?php echo $a ?></option>
            <?php endforeach; ?>
        </select>

        <select id="mesReceitas" style="width:100%; margin-bottom:10px; border:1px solid #7c3aed; color:#4B0082; border-radius:5px; padding:5px;">
            <?php foreach ($mesesDisponiveis[$anoDefault] ?? [] as $m): ?>
                <option value="<?php echo $m ?>"<?php echo $m == $mesDefault ? 'selected' : '' ?>><?php echo $meses[$m] ?></option>
            <?php endforeach; ?>
        </select>

        <div style="text-align:center; margin-bottom:10px;">
            <button id="btnVerRelatorio" style="padding:6px 12px; background:#7c3aed; color:#fff; border:none; border-radius:5px; margin-right:5px; cursor:pointer;">
                <i class="bi bi-table"></i> Visualizar
            </button>
            <button id="btnGerarPDF" style="padding:6px 12px; background:#FFD700; color:#4B0082; border:none; border-radius:5px; cursor:pointer;">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </button>
        </div>
    </div>

    <!-- Rodapé do Modal -->
    <div style="text-align:right; padding-top:5px;">
        <button id="fecharModal" style="padding:4px 10px; background:#7c3aed; color:#fff; border:none; border-radius:5px; cursor:pointer;">Fechar</button>
    </div>
</div>

<script>
    // =================================================================
    // JAVASCRIPT PARA CONTROLE DO MODAL E FILTROS
    // =================================================================

    // Seleciona os elementos do DOM para manipulação.
    const menuReceitas = document.getElementById('menuReceitas');
    const overlay = document.getElementById('overlayModal');
    const modal = document.getElementById('modalReceitas');
    const fechar = document.getElementById('fecharModal');

    // Eventos para abrir e fechar o modal.
    menuReceitas.onclick = () => {
        overlay.style.display = 'block';
        modal.style.display = 'block';
    }
    fechar.onclick = overlay.onclick = () => {
        overlay.style.display = 'none';
        modal.style.display = 'none';
    }

    // Seleciona os selects de ano/mês e obtém os dados do PHP.
    const selectAno = document.getElementById('anoReceitas');
    const selectMes = document.getElementById('mesReceitas');
    const mesesDisponiveisJS =                               <?php echo json_encode($mesesDisponiveis) ?>;
    const nomesMeses =                       <?php echo json_encode($meses) ?>;

    // Adiciona um listener para o select de ano. Quando o ano muda, atualiza as opções do select de mês.
    selectAno.addEventListener('change', () => {
        const ano = selectAno.value;
        selectMes.innerHTML = ''; // Limpa as opções atuais do mês.

        // Itera sobre os meses disponíveis para o ano selecionado e cria as novas opções.
        (mesesDisponiveisJS[ano] ?? []).forEach(m => {
            const opt = document.createElement('option');
            opt.value = m;
            opt.textContent = nomesMeses[m];
            selectMes.appendChild(opt);
        });

        // Pré-seleciona o primeiro mês disponível para o novo ano.
        selectMes.value = mesesDisponiveisJS[ano][0] ?? '';
    });

    // Evento para o botão "Visualizar", que abre o relatório em uma nova aba.
    document.getElementById('btnVerRelatorio').onclick = () => {
        window.open(`relatorios/relatorio_receitas.php?ano=${selectAno.value}&mes=${selectMes.value}`, '_blank');
    };

    // Evento para o botão "PDF", que abre o gerador de PDF em uma nova aba.
    document.getElementById('btnGerarPDF').onclick = () => {
        window.open(`relatorios/gerar_pdf_receitas.php?ano=${selectAno.value}&mes=${selectMes.value}`, '_blank');
    };
</script>
