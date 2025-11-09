<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include_once __DIR__ . '/../model/Usuario.class.php';

    $emailLogado = $_SESSION['email'] ?? '';
    $idUsuario   = $_SESSION['id_cad_usuario'] ?? null;

    if (! $idUsuario) {
        die("Erro: usuário não logado");
    }

    // Meses em português
    $meses = [
        1 => 'Janeiro', 2   => 'Fevereiro', 3 => 'Março', 4     => 'Abril',
        5 => 'Maio', 6      => 'Junho', 7     => 'Julho', 8     => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11  => 'Novembro', 12 => 'Dezembro',
    ];

    // Instancia a classe Usuario
    $objUsuario = new Usuario();

    // Obter anos e meses disponíveis
    $disponiveis      = $objUsuario->getAnosEMesesLancamentos($idUsuario);
    $anosDisponiveis  = $disponiveis['anos'];
    $mesesDisponiveis = $disponiveis['meses'];

    // Define ano/mês padrão
    $anoAtual   = date('Y');
    $mesAtual   = date('n');
    $anoDefault = in_array($anoAtual, $anosDisponiveis) ? $anoAtual : ($anosDisponiveis[0] ?? $anoAtual);
    $mesDefault = isset($mesesDisponiveis[$anoDefault]) && in_array($mesAtual, $mesesDisponiveis[$anoDefault])
        ? $mesAtual
        : ($mesesDisponiveis[$anoDefault][0] ?? $mesAtual);

    // Função para gerar modais
    function gerar_modal($idModal, $titulo, $acao_view, $acao_pdf, $corBotao, $anosDisponiveis, $mesesDisponiveis, $anoDefault, $mesDefault, $meses)
    {
    ?>
<div class="modal fade" id="<?php echo $idModal; ?>" tabindex="-1" aria-labelledby="<?php echo $idModal; ?>Label" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="<?php echo $idModal; ?>Label">Filtrar <?php echo $titulo; ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body position-relative">
        <form method="GET" action="<?php echo $acao_view ?>" target="_blank" class="row g-3">
          <input type="hidden" name="pagina" value="<?php echo strtolower($titulo) ?>">

          <div class="col-md-6">
            <label for="modalAno<?php echo $titulo ?>" class="form-label">Ano</label>
            <select name="ano" id="modalAno<?php echo $titulo; ?>" class="form-select" required>
              <?php foreach ($anosDisponiveis as $a): ?>
                <option value="<?php echo $a; ?>"<?php echo $a == $anoDefault ? 'selected' : ''; ?>><?php echo $a; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label for="modalMes<?php echo $titulo ?>" class="form-label">Mês</label>
            <select name="mes" id="modalMes<?php echo $titulo; ?>" class="form-select" required>
              <?php foreach ($mesesDisponiveis[$anoDefault] ?? [] as $m): ?>
                <option value="<?php echo $m; ?>"<?php echo $m == $mesDefault ? 'selected' : ''; ?>><?php echo $meses[$m]; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 text-center position-relative">
            <button type="submit" class="btn btn-<?php echo $corBotao; ?> me-2">
              <i class="bi bi-graph-up"></i> Visualizar
            </button>
            <a href="<?php echo $acao_pdf; ?>?ano=<?php echo $anoDefault; ?>&mes=<?php echo $mesDefault; ?>"
               target="_blank"
               class="btn btn-<?php echo $corBotao; ?>" id="btnPdf<?php echo $titulo; ?>">
               <i class="bi bi-file-earmark-pdf"></i> Gerar PDF
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
    const mesesDisponiveisJS =                                                                                                                                                                                                                                                                                                                                                                                                                                     <?php echo json_encode($mesesDisponiveis); ?>;
    const nomesMeses =                                                                                                                                                                                                                                                                                                                     <?php echo json_encode($meses); ?>;

    const selectAno = document.getElementById('modalAno<?php echo $titulo ?>');
    const selectMes = document.getElementById('modalMes<?php echo $titulo ?>');
    const btnPdf = document.getElementById('btnPdf<?php echo $titulo ?>');

    if(!selectAno || !selectMes || !btnPdf) return;

    selectAno.addEventListener('change',()=> {
        const ano = selectAno.value;
        selectMes.innerHTML='';
        if(!mesesDisponiveisJS[ano]) return;
        mesesDisponiveisJS[ano].forEach(m=>{
            const opt = document.createElement('option');
            opt.value = m;
            opt.textContent = nomesMeses[m];
            selectMes.appendChild(opt);
        });
        selectMes.value = mesesDisponiveisJS[ano][0];
        btnPdf.href = "<?php echo $acao_pdf; ?>?ano="+selectAno.value+"&mes="+selectMes.value;
    });

    selectMes.addEventListener('change',()=> {
        btnPdf.href = "<?php echo $acao_pdf; ?>?ano="+selectAno.value+"&mes="+selectMes.value;
    });
})();
</script>
<?php
    }
?>

<!-- ================= Sidebar ================= -->
<link rel="stylesheet" href="css/menu.css?v=1.2">
<nav class="sidebar">
  <div class="sidebar-header">
    <img src="imagens/logo.png" alt="Logo">
    <div class="sidebar-separator"></div>
    <div class="sidebar-user"><i class="bi bi-person-circle"></i>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               <?php echo htmlspecialchars($emailLogado); ?></div>
    <div class="sidebar-separator"></div>
  </div>

  <ul class="sidebar-nav nav flex-column">
    <li class="nav-item"><a class="nav-link" href="index.php?pagina=principal"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="index.php?pagina=inserir_lancamento"><i class="bi bi-journal-plus"></i> Lançamentos</a></li>

    <!-- Cadastros -->
    <li class="nav-item">
      <a class="nav-link btn-link dropdown-btn" href="#"><i class="bi bi-pencil-square"></i> Cadastros <span class="drop-arrow">▼</span></a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="index.php?pagina=inserir_banco"><i class="bi bi-caret-right-fill"></i> Bancos</a>
        <a class="dropdown-item" href="index.php?pagina=inserir_bandeira"><i class="bi bi-caret-right-fill"></i> Bandeiras</a>
        <a class="dropdown-item" href="index.php?pagina=inserir_cartao"><i class="bi bi-caret-right-fill"></i> Cartões</a>
        <a class="dropdown-item" href="index.php?pagina=inserir_forma"><i class="bi bi-caret-right-fill"></i> Recebimento e Pagamento</a>
        <a class="dropdown-item" href="index.php?pagina=inserir_plano"><i class="bi bi-caret-right-fill"></i> Plano de Contas</a>
      </div>
    </li>

    <!-- Consultas -->
    <li class="nav-item">
      <a class="nav-link btn-link dropdown-btn" href="#"><i class="bi bi-search"></i> Consultas <span class="drop-arrow">▼</span></a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="index.php?pagina=consultar_lancamento"><i class="bi bi-caret-right-fill"></i> Lançamentos</a>
        <hr class="dropdown-divider" style="border-color:white;">
        <a class="dropdown-item" href="index.php?pagina=consultar_banco"><i class="bi bi-caret-right-fill"></i> Bancos</a>
        <a class="dropdown-item" href="index.php?pagina=consultar_bandeira"><i class="bi bi-caret-right-fill"></i> Bandeiras</a>
        <a class="dropdown-item" href="index.php?pagina=consultar_cartao"><i class="bi bi-caret-right-fill"></i> Cartões</a>
        <a class="dropdown-item" href="index.php?pagina=consultar_forma"><i class="bi bi-caret-right-fill"></i> Recebimento e Pagamento</a>
        <a class="dropdown-item" href="index.php?pagina=consultar_plano"><i class="bi bi-caret-right-fill"></i> Plano de Contas</a>
      </div>
    </li>

    <!-- Relatórios -->
    <li class="nav-item">
      <a class="nav-link btn-link dropdown-btn" href="#"><i class="bi bi-file-earmark-text"></i> Relatórios <span class="drop-arrow">▼</span></a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalFiltroReceitas"><i class="bi bi-caret-right-fill"></i> Recebimentos</a>
        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalFiltroDespesas"><i class="bi bi-caret-right-fill"></i> Pagamentos</a>
        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalFiltroSaldo"><i class="bi bi-caret-right-fill"></i> Saldos</a>
      </div>
    </li>

    <div class="sidebar-separator"></div>
    <li class="nav-item"><a class="nav-link" href="index.php?pagina=alterar_senha"><i class="bi bi-key"></i> Alterar Senha</a></li>
    <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalSair"><i class="bi bi-box-arrow-right"></i> Sair</a></li>
  </ul>
</nav>

<!-- Toggle Mobile -->
<button class="sidebar-toggle" id="sidebarToggle"><span class="bar"></span><span class="bar"></span><span class="bar"></span></button>
<div id="sidebar-overlay"></div>

<!-- Modal de Sair -->
<div class="modal fade" id="modalSair" tabindex="-1" aria-labelledby="modalSairLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"> <!-- O cabeçalho já é roxo/dourado pelo CSS global -->
        <h5 class="modal-title" id="modalSairLabel">Confirmar Saída</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Você tem certeza que deseja sair do sistema?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Cancelar</button>
        <a href="index.php?pagina=sair" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> Sair</a>
      </div>
    </div>
  </div>
</div>

<?php
    // Gerar modais
    gerar_modal('modalFiltroReceitas', 'Receitas', 'relatorios/relatorio_receitas.php', 'relatorios/gerar_pdf_receitas.php', 'primary', $anosDisponiveis, $mesesDisponiveis, $anoDefault, $mesDefault, $meses);
    gerar_modal('modalFiltroDespesas', 'Despesas', 'relatorios/relatorio_despesas.php', 'relatorios/gerar_pdf_despesas.php', 'primary', $anosDisponiveis, $mesesDisponiveis, $anoDefault, $mesDefault, $meses);
    gerar_modal('modalFiltroSaldo', 'Saldo', 'relatorios/relatorio_saldo.php', 'relatorios/gerar_pdf_saldo.php', 'primary', $anosDisponiveis, $mesesDisponiveis, $anoDefault, $mesDefault, $meses);
?>

<!-- Modal de Aviso Genérico para Consultas -->
<div class="modal fade" id="modalAvisoConsulta" tabindex="-1" aria-labelledby="modalAvisoConsultaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAvisoConsultaLabel"><i class="bi bi-info-circle-fill"></i> Aviso</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        Nenhum registro foi encontrado com os critérios da sua pesquisa.
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
            <i class="bi bi-check-circle"></i> Entendido
        </button>
      </div>
    </div>
  </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Sidebar JS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.querySelector('.sidebar-toggle');
    const overlay = document.querySelector('#sidebar-overlay');

    toggleBtn.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', function() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    });

    // Dropdowns
    document.querySelectorAll('.dropdown-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const menu = btn.nextElementSibling;
            const isOpen = menu.classList.contains('show');

            document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
            document.querySelectorAll('.dropdown-btn').forEach(b => b.classList.remove('active'));

            if (!isOpen) {
                menu.classList.add('show');
                btn.classList.add('active');
            }
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown-btn') && !e.target.closest('.dropdown-menu')) {
            document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
            document.querySelectorAll('.dropdown-btn').forEach(b => b.classList.remove('active'));
        }
    });
});
</script>
