<?php
/**
 * API de Login
 *
 * Este endpoint é responsável por autenticar um usuário com base em e-mail e senha.
 * Se as credenciais forem válidas, ele gera um token JWT (JSON Web Token) e o retorna
 * junto com os dados básicos do usuário.
 *
 * Método HTTP: POST
 * Corpo da Requisição (JSON):
 * {
 *   "email": "user@example.com",
 *   "senha": "password123"
 * }
 *
 * Resposta de Sucesso (JSON):
 * {
 *   "status": "ok",
 *   "message": "Login realizado com sucesso!",
 *   "token": "ey...",
 *   "user": { "id": 1, "nome": "Nome do Usuário", "email": "user@example.com" }
 * }
 *
 * Resposta de Erro (JSON):
 * {
 *   "status": "erro",
 *   "message": "Mensagem de erro detalhada."
 * }
 */

// =================================================================
// CONFIGURAÇÃO DOS CABEÇALHOS E DEPENDÊNCIAS
// =================================================================

// Define os cabeçalhos para permitir requisições de qualquer origem (CORS) e especificar o tipo de conteúdo.
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Inclui as dependências necessárias.
require_once __DIR__ . '/../model/Conexao.class.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/jwt_config.php';

// Usa as classes da biblioteca JWT.
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Embora APIs RESTful sejam geralmente 'stateless', iniciar a sessão pode ser útil
// se houver alguma integração com partes do sistema que usam sessões PHP.
session_start();

// =================================================================
// LEITURA E VALIDAÇÃO DOS DADOS DE ENTRADA
// =================================================================

// Lê o corpo da requisição (raw JSON) e o decodifica para um array associativo.
$data  = json_decode(file_get_contents("php://input"), true);
$email = trim($data['email'] ?? '');
$senha = trim($data['senha'] ?? '');

// Validação básica para garantir que os campos essenciais foram enviados.
if (empty($email) || empty($senha)) {
    http_response_code(400); // Bad Request
    echo json_encode([
        "status"  => "erro",
        "message" => "E-mail e senha são obrigatórios.",
    ]);
    exit;
}

// =================================================================
// AUTENTICAÇÃO E GERAÇÃO DO TOKEN
// =================================================================

// Estabelece a conexão com o banco de dados.
$conexao = new Conexao();
$pdo     = $conexao->conectar();

if (! $pdo) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        "status"  => "erro",
        "message" => "Erro ao conectar ao banco de dados.",
    ]);
    exit;
}

try {
    // Busca o usuário pelo e-mail fornecido.
    $sql  = "SELECT * FROM tb_cad_usuario WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica se o usuário existe e se a senha fornecida corresponde ao hash armazenado no banco.
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        // Define o payload (dados) do token JWT.
        $payload = [
            "iss"     => "gzfinanceiropessoal.com.br",       // Emissor do token
            "iat"     => time(),                             // Timestamp de quando o token foi gerado
            "exp"     => time() + (10 * 365 * 24 * 60 * 60), // Expira em 10 anos
            "user_id" => $usuario['id_cad_usuario'],
            "email"   => $usuario['email'],
        ];

        // Codifica o payload para gerar o token JWT.
        $jwt = JWT::encode($payload, JWT_SECRET_KEY, JWT_ALGORITHM);

                                 // Retorna uma resposta de sucesso com o token e os dados do usuário.
        http_response_code(200); // OK
        echo json_encode([
            "status"  => "ok",
            "message" => "Login realizado com sucesso!",
            "token"   => $jwt,
            "user"    => [
                "id"    => (int) $usuario['id_cad_usuario'],
                "nome"  => $usuario['nome_usuario'],
                "email" => $usuario['email'],
            ],
        ]);
    } else {
                                 // Se as credenciais estiverem incorretas, retorna um erro de não autorizado.
        http_response_code(401); // Unauthorized
        echo json_encode([
            "status"  => "erro",
            "message" => "E-mail ou senha inválidos.",
        ]);
    }
} catch (Exception $e) {
                             // Captura qualquer exceção inesperada durante o processo.
    http_response_code(500); // Internal Server Error
    echo json_encode([
        "status"  => "erro",
        "message" => "Erro interno do servidor: " . $e->getMessage(),
    ]);
}
