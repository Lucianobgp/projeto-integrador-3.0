<?php
/**
 * Classe Conexao
 *
 * Responsável por estabelecer e gerenciar a conexão com o banco de dados
 * utilizando PDO (PHP Data Objects). As credenciais de conexão estão
 * definidas como atributos privados.
 *
 * @version 1.1
 */
class Conexao
{
    /**
     * @var string Host do banco de dados.
     */
    private $host = "db_financaspi.mysql.dbaas.com.br";

    /**
     * @var string Nome do banco de dados.
     */
    private $db_name = "db_financaspi";

    /**
     * @var string Usuário de acesso ao banco de dados.
     */
    private $user = "db_financaspi";

    /**
     * @var string Senha de acesso ao banco de dados.
     * @note Em um ambiente de produção, é altamente recomendável não armazenar
     *       credenciais diretamente no código. Use variáveis de ambiente (.env) para segurança.
     */
    private $pwd = "Gzfinanceiro1@";

    /**
     * @var PDO|null Armazena a instância do objeto PDO após a conexão.
     */
    private $link = null;

    /**
     * Estabelece uma conexão com o banco de dados usando PDO.
     *
     * @return PDO|false Retorna um objeto PDO em caso de sucesso ou false em caso de falha.
     */
    public function conectar()
    {
        try {
            // A string de conexão (DSN) define o driver, host, nome do banco e o charset.
            // Usar utf8mb4 é a melhor prática para garantir compatibilidade com todos os caracteres Unicode.
            $pdo        = new PDO("mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4", $this->user, $this->pwd);
            $this->link = $pdo;
            return $this->link;
        } catch (PDOException $e) {
            // Em um ambiente de produção, o ideal é registrar o erro em um log em vez de exibi-lo.
            // error_log('Erro de conexão: ' . $e->getMessage());
            return false;
        }
    }
}
