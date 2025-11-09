<?php
/**
 * Validador de Token JWT
 *
 * Este script contém uma função reutilizável para validar o token JWT
 * enviado no cabeçalho 'Authorization' das requisições da API.
 */

// Inclui as dependências necessárias para a validação.
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/jwt_config.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Valida o token JWT da requisição.
 *
 * @return stdClass Retorna o payload decodificado do token em caso de sucesso.
 * @throws Exception Lança uma exceção com código de status HTTP em caso de falha.
 */
function validar_token()
{
    // Obtém o cabeçalho de autorização.
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? null;

    if (! $authHeader || ! preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        throw new Exception("Token de autorização não fornecido ou malformatado.", 401);
    }

    $jwt = $matches[1];

    try {
        // Decodifica o token usando a chave secreta e o algoritmo definidos.
        $decoded = JWT::decode($jwt, new Key(JWT_SECRET_KEY, JWT_ALGORITHM));
        return $decoded;
    } catch (Exception $e) {
        // Captura qualquer erro na decodificação (expirado, assinatura inválida, etc.).
        throw new Exception("Token inválido ou expirado: " . $e->getMessage(), 401);
    }
}
