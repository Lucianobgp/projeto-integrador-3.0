<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../model/Conexao.class.php'; // Inclui a conexão para a consulta direta
require_once __DIR__ . '/validar_token.php';

use Firebase\JWT\Key;

// ================================================================
// Pega token JWT do cabeçalho Authorization
// ================================================================
$id_usuario = null;

try {
    $decoded    = validar_token();
    $id_usuario = $decoded->user_id ?? null;
    if (! $id_usuario) {
        throw new Exception("ID de usuário não encontrado no token.", 401);
    }
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 401);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    exit;
}

// Recebe ano e mês
$anoSelecionado = $_GET['ano'] ?? $_POST['ano'] ?? date('Y');
$mesSelecionado = $_GET['mes'] ?? $_POST['mes'] ?? date('n');

// ================================================================
// LÓGICA DE BANCO DE DADOS (movida do Controller e Model)
// ================================================================
$conexao = new Conexao();
$pdo     = $conexao->conectar();

// Validação crucial: verifica se a conexão com o banco de dados foi bem-sucedida.
if (! $pdo) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        "status"  => "erro",
        "message" => "Erro crítico: Não foi possível conectar ao banco de dados.",
    ]);
    exit;
}

// 1. Busca de anos e meses disponíveis
$sqlAnosMeses = "SELECT DISTINCT YEAR(data_venc) AS ano, MONTH(data_venc) AS mes
                 FROM tb_lancamento
                 WHERE id_cad_usuario = :idUsuario
                 ORDER BY ano DESC, mes DESC";
$stmtAnosMeses = $pdo->prepare($sqlAnosMeses);
$stmtAnosMeses->bindValue(':idUsuario', $id_usuario, PDO::PARAM_INT);
$stmtAnosMeses->execute();
$disponiveis = $stmtAnosMeses->fetchAll(PDO::FETCH_ASSOC);

$anosDisponiveis        = [];
$mesesDisponiveisPorAno = [];
if ($disponiveis) {
    $anosDisponiveis = array_values(array_unique(array_column($disponiveis, 'ano')));
    foreach ($anosDisponiveis as $anoTemp) {
        // Garante que os meses sejam retornados como números inteiros
        $mesesDoAno = array_column(array_filter($disponiveis, fn($d) => $d['ano'] == $anoTemp), 'mes');
        // Converte cada mês (que pode vir como string do DB) para inteiro.
        $mesesDisponiveisPorAno[$anoTemp] = array_map('intval', $mesesDoAno);
    }
}

// 2. Busca dos totais de Receita (id_cad_tipo = 1) e Despesa (id_cad_tipo = 2)
$sqlTotais = "SELECT
                SUM(CASE WHEN id_cad_tipo = 1 THEN valor_lanc ELSE 0 END) as total_receitas,
                SUM(CASE WHEN id_cad_tipo = 2 THEN valor_lanc ELSE 0 END) as total_despesas
              FROM tb_lancamento
              WHERE id_cad_usuario = :idUsuario
                AND YEAR(data_venc) = :ano
                AND MONTH(data_venc) = :mes";
$stmtTotais = $pdo->prepare($sqlTotais);
$stmtTotais->bindValue(':idUsuario', $id_usuario, PDO::PARAM_INT);
$stmtTotais->bindValue(':ano', $anoSelecionado, PDO::PARAM_INT);
$stmtTotais->bindValue(':mes', $mesSelecionado, PDO::PARAM_INT);
$stmtTotais->execute();
$totais = $stmtTotais->fetch(PDO::FETCH_ASSOC);

$rawReceita = $totais['total_receitas'] ?? 0.0;
$rawDespesa = $totais['total_despesas'] ?? 0.0;
$rawSaldo   = $rawReceita - $rawDespesa;

// Retorna JSON
echo json_encode([
    'status'                 => 'ok',
    // Retornando os valores numéricos brutos para o app, garantindo que sejam float
    'receita'                => (float) $rawReceita,
    'despesa'                => (float) $rawDespesa,
    'saldo'                  => (float) $rawSaldo,
    'anoSelecionado'         => (int) ($anosDisponiveis[0] ?? $anoSelecionado),                                                // Garante que o ano selecionado esteja na lista
    'mesSelecionado'         => (int) ($mesesDisponiveisPorAno[$anosDisponiveis[0] ?? $anoSelecionado][0] ?? $mesSelecionado), // Garante o mês correto
    'anosDisponiveis'        => $anosDisponiveis,
    'mesesDisponiveisPorAno' => $mesesDisponiveisPorAno,
]);
