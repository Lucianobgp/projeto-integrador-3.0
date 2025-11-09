<?php
// Função centralizada para enviar respostas JSON com os cabeçalhos CORS corretos.
function send_json_response($data, $statusCode = 200)
{
    // Garante que os cabeçalhos CORS sejam enviados em todas as respostas.
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Authorization, Content-Type");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header('Content-Type: application/json; charset=utf-8');

    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}

require_once __DIR__ . '/../model/Conexao.class.php';
require_once __DIR__ . '/validar_token.php';

// Responde à requisição pre-flight OPTIONS do navegador para CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Apenas envia os cabeçalhos de permissão e encerra.
    send_json_response(null, 204);
}

// ================================================================
// AUTENTICAÇÃO COM TOKEN JWT
// ================================================================
$id_usuario = null;

try {
    // Usa a função centralizada para validar o token e obter o payload
    $decoded    = validar_token();
    $id_usuario = $decoded->user_id ?? null;

    if (! $id_usuario) {
        throw new Exception("ID de usuário não encontrado no token.", 401);
    }
} catch (Exception $e) {
    // Usa a nova função para garantir que a resposta de erro tenha os cabeçalhos CORS.
    send_json_response(['status' => 'error', 'message' => $e->getMessage()], $e->getCode() ?: 401);
}

// ================================================================
// CONEXÃO COM O BANCO DE DADOS
// ================================================================
$conexao = new Conexao();
$pdo     = $conexao->conectar();

if (! $pdo) {
    send_json_response(['status' => 'error', 'message' => 'Falha ao conectar ao banco de dados.'], 500);
}

// ================================================================
// CONSULTAS PARA POPULAR OS SELECTS
// ================================================================
try {
    // Tipos de lançamento
    $sqlTipos = "SELECT id_cad_tipo AS id, desc_tipo AS descricao
                 FROM tb_cad_tipo ORDER BY id_cad_tipo ASC";
    $tipos = $pdo->query($sqlTipos)->fetchAll(PDO::FETCH_ASSOC);

    // Planos de contas (do usuário)
    $sqlPlanos = "SELECT id_cad_plano AS id, desc_plano AS descricao
                  FROM tb_cad_plano
                  WHERE id_cad_usuario = :idUsuario
                  ORDER BY desc_plano ASC";
    $stmtPlanos = $pdo->prepare($sqlPlanos);
    $stmtPlanos->bindValue(':idUsuario', $id_usuario, PDO::PARAM_INT);
    $stmtPlanos->execute();
    $planos = $stmtPlanos->fetchAll(PDO::FETCH_ASSOC);

    // Formas de pagamento
    // Esta tabela é específica do usuário
    $sqlFormas = "SELECT id_cad_forma AS id, desc_forma AS descricao
                  FROM tb_cad_forma
                  WHERE id_cad_usuario = :idUsuario
                  ORDER BY desc_forma ASC";
    $stmtFormas = $pdo->prepare($sqlFormas);
    $stmtFormas->bindValue(':idUsuario', $id_usuario, PDO::PARAM_INT);
    $stmtFormas->execute();
    $formas = $stmtFormas->fetchAll(PDO::FETCH_ASSOC);

    // Bancos do usuário
    $sqlBancos = "SELECT id_cad_banco AS id, nome_banco AS descricao
                  FROM tb_cad_banco
                  WHERE id_cad_usuario = :idUsuario
                  ORDER BY nome_banco ASC";
    $stmtBancos = $pdo->prepare($sqlBancos);
    $stmtBancos->bindValue(':idUsuario', $id_usuario, PDO::PARAM_INT);
    $stmtBancos->execute();
    $bancos = $stmtBancos->fetchAll(PDO::FETCH_ASSOC);

    // Cartões do usuário
    $sqlCartoes = "SELECT id_cad_cartao AS id, nome_cartao AS descricao
                   FROM tb_cad_cartao
                   WHERE id_cad_usuario = :idUsuario
                   ORDER BY nome_cartao ASC";
    $stmtCartoes = $pdo->prepare($sqlCartoes);
    $stmtCartoes->bindValue(':idUsuario', $id_usuario, PDO::PARAM_INT);
    $stmtCartoes->execute();
    $cartoes = $stmtCartoes->fetchAll(PDO::FETCH_ASSOC);

    // Bandeiras de cartão do usuário
    $sqlBandeiras = "SELECT id_cad_band AS id, nome_band AS descricao
                     FROM tb_cad_bandeira
                     WHERE id_cad_usuario = :idUsuario
                     ORDER BY nome_band ASC";
    $stmtBandeiras = $pdo->prepare($sqlBandeiras);
    $stmtBandeiras->bindValue(':idUsuario', $id_usuario, PDO::PARAM_INT);
    $stmtBandeiras->execute();
    $bandeiras = $stmtBandeiras->fetchAll(PDO::FETCH_ASSOC);

    // Usa a função para enviar a resposta de sucesso.
    send_json_response([
        'status'    => 'ok',
        'tipos'     => $tipos,
        'planos'    => $planos,
        'formas'    => $formas,
        'bandeiras' => $bandeiras,
        'bancos'    => $bancos,
        'cartoes'   => $cartoes,
    ]);

} catch (Exception $e) {
    send_json_response([
        'status'  => 'error',
        'message' => 'Erro ao carregar selects: ' . $e->getMessage(),
    ], 500);
}
