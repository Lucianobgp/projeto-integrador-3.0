<?php
/**
 * API de Lançamentos
 *
 * Este endpoint é responsável por receber e salvar um novo lançamento (receita ou despesa)
 * para o usuário autenticado.
 *
 * Método HTTP: POST
 * Corpo da Requisição (JSON):
 * {
 *   "id_tipo_lancamento": 1,
 *   "descricao": "Salário",
 *   "valor": 5000.00,
 *   "data_vencimento": "2024-05-30",
 *   "id_plano_conta": 1,
 *   "id_forma_pagamento": 1,
 *   "id_banco": 1,
 *   "id_cartao": null,
 *   "data_pagamento": "2024-05-30"
 * }
 */

// =================================================================
// CONFIGURAÇÃO DOS CABEÇALHOS E DEPENDÊNCIAS
// =================================================================

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../model/Conexao.class.php';
require_once __DIR__ . '/validar_token.php';

// ================================================================
// VALIDAÇÃO DO TOKEN E OBTENÇÃO DO ID DO USUÁRIO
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

// ================================================================
// LEITURA, VALIDAÇÃO E INSERÇÃO DOS DADOS
// ================================================================

$data = json_decode(file_get_contents("php://input"), true);

// Validação dos campos obrigatórios
$required_fields = ['id_tipo_lancamento', 'descricao', 'valor', 'data_vencimento', 'id_plano_conta', 'id_forma_pagamento'];
foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => "O campo '{$field}' é obrigatório."]);
        exit;
    }
}

try {
    $conexao = new Conexao();
    $pdo     = $conexao->conectar();

    if (! $pdo) {
        throw new Exception("Não foi possível conectar ao banco de dados.");
    }

    $sql = "INSERT INTO tb_lancamento (
                id_cad_tipo, id_cad_plano, desc_lanc, data_venc, valor_lanc,
                id_cad_forma, id_cad_banco, id_cad_cartao, data_rec_pag, id_cad_usuario
            ) VALUES (
                :id_cad_tipo, :id_cad_plano, :desc_lanc, :data_venc, :valor_lanc,
                :id_cad_forma, :id_cad_banco, :id_cad_cartao, :data_rec_pag, :id_cad_usuario
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':id_cad_tipo', $data['id_tipo_lancamento'], PDO::PARAM_INT);
    $stmt->bindValue(':id_cad_plano', $data['id_plano_conta'], PDO::PARAM_INT);
    $stmt->bindValue(':desc_lanc', $data['descricao'], PDO::PARAM_STR);
    $stmt->bindValue(':data_venc', $data['data_vencimento'], PDO::PARAM_STR);
    $stmt->bindValue(':valor_lanc', $data['valor'], PDO::PARAM_STR);
    $stmt->bindValue(':id_cad_forma', $data['id_forma_pagamento'], PDO::PARAM_INT);
    $stmt->bindValue(':id_cad_banco', $data['id_banco'] ?? null, PDO::PARAM_INT);
    $stmt->bindValue(':id_cad_cartao', $data['id_cartao'] ?? null, PDO::PARAM_INT);
    $stmt->bindValue(':data_rec_pag', $data['data_pagamento'] ?? null, PDO::PARAM_STR);
    $stmt->bindValue(':id_cad_usuario', $id_usuario, PDO::PARAM_INT);

    if ($stmt->execute()) {
        http_response_code(201); // Created
        echo json_encode(['status' => 'ok', 'message' => 'Lançamento salvo com sucesso!']);
    } else {
        throw new Exception("Falha ao executar a inserção no banco de dados.");
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erro interno ao salvar o lançamento: ' . $e->getMessage(),
    ]);
}
