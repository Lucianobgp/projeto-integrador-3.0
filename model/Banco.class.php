<?php
// incluir classe conexão
include_once 'Conexao.class.php';
/**
 * Classe Banco (Model)
 *
 * Representa a entidade 'banco' e é responsável por todas as interações
 * com a tabela `tb_cad_banco` no banco de dados.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Banco extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    private $id_cad_banco;
    private $nome_banco;
    private $num_agencia;
    private $num_conta;
    private $id_cad_usuario;

    // =================================================================
    // Getters e Setters para os atributos
    // =================================================================
    public function getIdCadBanco()
    {
        return $this->id_cad_banco;
    }

    public function setIdCadBanco($id_cad_banco)
    {
        $this->id_cad_banco = $id_cad_banco;
    }

    public function getNomeBanco()
    {
        return $this->nome_banco;
    }

    public function setNomeBanco($nome_banco)
    {
        $this->nome_banco = $nome_banco;
    }

    public function getNumAgencia()
    {
        return $this->num_agencia;
    }

    public function setNumAgencia($num_agencia)
    {
        $this->num_agencia = $num_agencia;
    }

    public function getNumConta()
    {
        return $this->num_conta;
    }

    public function setNumConta($num_conta)
    {
        $this->num_conta = $num_conta;
    }

    public function getIdCadUsuario()
    {
        return $this->id_cad_usuario;
    }

    public function setIdCadUsuario($id_cad_usuario)
    {
        $this->id_cad_usuario = $id_cad_usuario;
    }

    // =================================================================
    // Método para INSERIR um novo banco no banco de dados.
    // =================================================================
    /**
     * Insere um novo banco no banco de dados.
     *
     * @param string $nome_banco Nome do banco.
     * @param string $num_agencia Número da agência.
     * @param string $num_conta Número da conta.
     * @param int $id_cad_usuario ID do usuário proprietário do registro.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function inserirBanco($nome_banco, $num_agencia, $num_conta, $id_cad_usuario)
    {
        // Define os valores dos atributos do objeto, tratando os dados (ex: para maiúsculas).
        $this->setNomeBanco(mb_strtoupper($nome_banco, 'UTF-8'));
        $this->setNumAgencia(mb_strtoupper($num_agencia, 'UTF-8'));
        $this->setNumConta(mb_strtoupper($num_conta, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL para inserção usando prepared statements para segurança.
        $sql = "INSERT INTO tb_cad_banco (id_cad_banco, nome_banco, num_agencia, num_conta, id_cad_usuario)
                VALUES (NULL, :nome_banco, :num_agencia, :num_conta, :id_cad_usuario)";

        // Bloco try-catch para tratamento de erros de banco de dados.
        try {
            // Obtém a conexão com o banco de dados.
            $bd = $this->conectar();
            // Prepara a query SQL.
            $query = $bd->prepare($sql);

            // Associa os valores dos atributos aos parâmetros da query (prevenção de SQL Injection).
            $query->bindValue(':nome_banco', $this->getNomeBanco(), PDO::PARAM_STR);
            $query->bindValue(':num_agencia', $this->getNumAgencia(), PDO::PARAM_STR);
            $query->bindValue(':num_conta', $this->getNumConta(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            // Executa a query no banco de dados.
            $query->execute();

            // Retorna true se a inserção foi bem-sucedida.
            return true;

        } catch (PDOException $e) {
            // Em caso de erro, retorna false. Opcional: registrar o erro em um log.
            // error_log("Erro ao inserir banco: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para CONSULTAR bancos no banco de dados.
    // =================================================================
    /**
     * Consulta bancos com base no nome e no ID do usuário.
     *
     * @param string|null $nome_banco Nome do banco para filtrar (opcional).
     * @param int $id_cad_usuario ID do usuário para filtrar os resultados.
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarBanco($nome_banco, $id_cad_usuario)
    {
        // Define os valores dos atributos para a consulta.
        $this->setNomeBanco($nome_banco);
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL base.
        $sql = "SELECT * FROM tb_cad_banco where true ";

        // Se um nome de banco foi fornecido, adiciona um filtro LIKE.
        if ($this->getNomeBanco() != null) {
            $sql .= " and nome_banco like :nome_banco";
        }

        // Adiciona o filtro obrigatório por ID do usuário para garantir que ele só veja seus próprios dados.
        $sql .= " and id_cad_usuario = :id_cad_usuario";

        // Ordena os resultados por nome do banco.
        $sql .= " order by nome_banco ";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            // Associa o valor do nome do banco se ele foi fornecido.
            if ($this->getNomeBanco() != null) {
                $this->setNomeBanco("%" . $nome_banco . "%");
                $query->bindValue(':nome_banco', $this->getNomeBanco(), PDO::PARAM_STR);
            }
            // Associa o ID do usuário.
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();

            // Retorna todos os resultados encontrados como um array de objetos.
            $resultado = $query->fetchAll(PDO::FETCH_OBJ);
            return $resultado;

        } catch (PDOException $e) {
            // Em caso de erro, retorna false.
            return false;
        }
    }

    // =================================================================
    // Método para ALTERAR um banco existente no banco de dados.
    // =================================================================
    /**
     * Altera os dados de um banco existente.
     *
     * @param int $id_cad_banco ID do banco a ser alterado.
     * @param string $nome_banco Novo nome do banco.
     * @param string $num_agencia Novo número da agência.
     * @param string $num_conta Novo número da conta.
     * @param int $id_cad_usuario ID do usuário proprietário do registro.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarBanco($id_cad_banco, $nome_banco, $num_agencia, $num_conta, $id_cad_usuario)
    {
        // Define os atributos do objeto com os novos dados.
        $this->setIdCadBanco($id_cad_banco);
        $this->setNomeBanco(mb_strtoupper($nome_banco, 'UTF-8'));
        $this->setNumAgencia(mb_strtoupper($num_agencia, 'UTF-8'));
        $this->setNumConta(mb_strtoupper($num_conta, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL para atualização, incluindo o `id_cad_usuario` na cláusula WHERE por segurança.
        $sql = "UPDATE tb_cad_banco
                SET nome_banco = :nome_banco, num_agencia = :num_agencia, num_conta = :num_conta
                WHERE id_cad_banco = :id_cad_banco AND id_cad_usuario = :id_cad_usuario";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            // Associa todos os parâmetros à query.
            $query->bindValue(':id_cad_banco', $this->getIdCadBanco(), PDO::PARAM_INT);
            $query->bindValue(':nome_banco', $this->getNomeBanco(), PDO::PARAM_STR);
            $query->bindValue(':num_agencia', $this->getNumAgencia(), PDO::PARAM_STR);
            $query->bindValue(':num_conta', $this->getNumConta(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);

            $query->execute();

            // Retorna true se a alteração foi bem-sucedida.
            return true;

        } catch (PDOException $e) {
            // Em caso de erro, retorna false.
            return false;
        }
    }

    // =================================================================
    // Método para EXCLUIR um banco do banco de dados.
    // =================================================================
    /**
     * Exclui um banco do banco de dados.
     *
     * @param int $id_cad_banco ID do banco a ser excluído.
     * @param int $id_cad_usuario ID do usuário proprietário do registro.
     * @return string Retorna "sucesso", "em_uso" ou "falha".
     */
    public function excluirBanco($id_cad_banco, $id_cad_usuario)
    {
        // Define os atributos para a exclusão.
        $this->setIdCadBanco($id_cad_banco);
        $this->setIdCadUsuario($id_cad_usuario);

        try {
            $bd = $this->conectar();

            // Passo 1: Verificar se o banco está sendo usado em algum lançamento.
            // Isso previne a exclusão de um registro que possui dependências (integridade referencial).
            $sqlVerifica   = "SELECT COUNT(*) as total FROM tb_lancamento WHERE id_cad_banco = :id_cad_banco AND id_cad_usuario = :id_cad_usuario";
            $queryVerifica = $bd->prepare($sqlVerifica);
            $queryVerifica->bindValue(':id_cad_banco', $this->getIdCadBanco(), PDO::PARAM_INT);
            $queryVerifica->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $queryVerifica->execute();
            $resultado = $queryVerifica->fetch(PDO::FETCH_OBJ);

            // Se a contagem for maior que zero, o banco está em uso e não pode ser excluído.
            if ($resultado && $resultado->total > 0) {
                return "em_uso"; // Retorna um status específico para o Controller tratar.
            }

            // Passo 2: Se não estiver em uso, prosseguir com a exclusão.
            $sql   = "DELETE FROM tb_cad_banco WHERE id_cad_banco = :id_cad_banco AND id_cad_usuario = :id_cad_usuario";
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_banco', $this->getIdCadBanco(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            // Verifica se alguma linha foi realmente afetada pela query.
            if ($query->rowCount() > 0) {
                return "sucesso"; // Retorna status de sucesso.
            }
            // Se nenhuma linha foi afetada (ex: ID não existia), retorna falha.
            return "falha";

        } catch (PDOException $e) {
            // Em caso de erro de banco de dados, retorna falha.
            return "falha";
        }
    }
}
