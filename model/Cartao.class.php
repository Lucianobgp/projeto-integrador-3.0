<?php
// incluir classe conexão
include_once 'Conexao.class.php';
/**
 * Classe Cartao (Model)
 *
 * Representa a entidade 'cartão' e é responsável por todas as interações
 * com a tabela `tb_cad_cartao` no banco de dados.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Cartao extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    private $id_cad_cartao;
    private $id_cad_band;
    private $nome_cartao;
    private $num_cartao;
    private $id_cad_usuario;

    // =================================================================
    // Getters & Setters para os atributos
    // =================================================================
    public function getIdCadCartao()
    {
        return $this->id_cad_cartao;
    }

    public function setIdCadCartao($id_cad_cartao)
    {
        $this->id_cad_cartao = $id_cad_cartao;
    }

    public function getIdCadBand()
    {
        return $this->id_cad_band;
    }

    public function setIdCadBand($id_cad_band)
    {
        $this->id_cad_band = $id_cad_band;
    }

    public function getNomeCartao()
    {
        return $this->nome_cartao;
    }

    public function setNomeCartao($nome_cartao)
    {
        $this->nome_cartao = $nome_cartao;
    }

    public function getNumCartao()
    {
        return $this->num_cartao;
    }

    public function setNumCartao($num_cartao)
    {
        $this->num_cartao = $num_cartao;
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
    // Método para INSERIR um novo cartão no banco de dados.
    // =================================================================
    /**
     * Insere um novo cartão no banco de dados.
     *
     * @param int $id_cad_band ID da bandeira do cartão.
     * @param string $nome_cartao Nome/apelido do cartão.
     * @param string $num_cartao Número do cartão (ou final).
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function inserirCartao($id_cad_band, $nome_cartao, $num_cartao, $id_cad_usuario)
    {
        // Define os atributos do objeto, tratando os dados (ex: para maiúsculas).
        $this->setIdCadBand($id_cad_band);
        $this->setNomeCartao(mb_strtoupper($nome_cartao, 'UTF-8'));
        $this->setNumCartao(mb_strtoupper($num_cartao, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // Monta a query SQL para inserção usando prepared statements.
        $sql = "INSERT INTO tb_cad_cartao (id_cad_cartao, id_cad_band, nome_cartao, num_cartao, id_cad_usuario)
                VALUES (NULL, :id_cad_band, :nome_cartao, :num_cartao, :id_cad_usuario)";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_band', $this->getIdCadBand(), PDO::PARAM_INT);
            $query->bindValue(':nome_cartao', $this->getNomeCartao(), PDO::PARAM_STR);
            $query->bindValue(':num_cartao', $this->getNumCartao(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();
            return true;

        } catch (PDOException $e) {
            // error_log("Erro ao inserir cartão: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para CONSULTAR cartões no banco de dados.
    // =================================================================
    /**
     * Consulta cartões, juntando com a tabela de bandeiras.
     *
     * @param string|null $nome_cartao Nome do cartão para filtrar (opcional).
     * @param int $id_cad_usuario ID do usuário para filtrar os resultados.
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarCartao($nome_cartao, $id_cad_usuario)
    {
        $this->setNomeCartao($nome_cartao);
        $this->setIdCadUsuario($id_cad_usuario);

        // Query com LEFT JOIN para obter o nome da bandeira.
        $sql = "SELECT tc.id_cad_cartao, tb.id_cad_band, tb.nome_band, tc.nome_cartao, tc.num_cartao
                FROM tb_cad_cartao AS tc
                LEFT JOIN tb_cad_bandeira AS tb ON tc.id_cad_band = tb.id_cad_band
                WHERE true";
        // Adiciona filtro por nome se fornecido.
        if ($this->getNomeCartao() != null) {
            $sql .= " AND tc.nome_cartao LIKE :nome_cartao";
        }

        $sql .= " AND tc.id_cad_usuario = :id_cad_usuario";
        $sql .= " ORDER BY tc.nome_cartao";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            if ($this->getNomeCartao() != null) {
                $this->setNomeCartao("%" . $nome_cartao . "%");
                $query->bindValue(':nome_cartao', $this->getNomeCartao(), PDO::PARAM_STR);
            }
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            // error_log("Erro ao consultar cartão: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para ALTERAR um cartão existente no banco de dados.
    // =================================================================
    /**
     * Altera os dados de um cartão existente.
     *
     * @param int $id_cad_cartao ID do cartão a ser alterado.
     * @param int $id_cad_band Novo ID da bandeira.
     * @param string $nome_cartao Novo nome do cartão.
     * @param string $num_cartao Novo número do cartão.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarCartao($id_cad_cartao, $id_cad_band, $nome_cartao, $num_cartao, $id_cad_usuario)
    {
        $this->setIdCadCartao($id_cad_cartao);
        $this->setIdCadBand($id_cad_band);
        $this->setNomeCartao(mb_strtoupper($nome_cartao, 'UTF-8'));
        $this->setNumCartao(mb_strtoupper($num_cartao, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // A cláusula WHERE inclui o id_cad_usuario para garantir que um usuário não altere dados de outro.
        $sql = "UPDATE tb_cad_cartao
                SET id_cad_band = :id_cad_band, nome_cartao = :nome_cartao, num_cartao = :num_cartao
                WHERE id_cad_cartao = :id_cad_cartao AND id_cad_usuario = :id_cad_usuario";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_cartao', $this->getIdCadCartao(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_band', $this->getIdCadBand(), PDO::PARAM_INT);
            $query->bindValue(':nome_cartao', $this->getNomeCartao(), PDO::PARAM_STR);
            $query->bindValue(':num_cartao', $this->getNumCartao(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();
            return true;

        } catch (PDOException $e) {
            // error_log("Erro ao alterar cartão: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para EXCLUIR um cartão do banco de dados.
    // =================================================================
    /**
     * Exclui um cartão do banco de dados, verificando antes se ele está em uso.
     *
     * @param int $id_cad_cartao ID do cartão a ser excluído.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return string Retorna "sucesso", "em_uso" ou "falha".
     */
    public function excluirCartao($id_cad_cartao, $id_cad_usuario)
    {
        $this->setIdCadCartao($id_cad_cartao);
        $this->setIdCadUsuario($id_cad_usuario);

        try {
            $bd = $this->conectar();

            // Passo 1: Verificar se o cartão está em uso por algum lançamento para manter a integridade referencial.
            $sqlVerifica   = "SELECT COUNT(*) as total FROM tb_lancamento WHERE id_cad_cartao = :id_cad_cartao AND id_cad_usuario = :id_cad_usuario";
            $queryVerifica = $bd->prepare($sqlVerifica);
            $queryVerifica->bindValue(':id_cad_cartao', $this->getIdCadCartao(), PDO::PARAM_INT);
            $queryVerifica->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $queryVerifica->execute();
            $resultado = $queryVerifica->fetch(PDO::FETCH_OBJ);

            if ($resultado && $resultado->total > 0) {
                return "em_uso"; // Retorna um status específico para o Controller tratar a mensagem.
            }

            // Passo 2: Se não estiver em uso, prosseguir com a exclusão.
            $sql   = "DELETE FROM tb_cad_cartao WHERE id_cad_cartao = :id_cad_cartao AND id_cad_usuario = :id_cad_usuario";
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_cartao', $this->getIdCadCartao(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            return ($query->rowCount() > 0) ? "sucesso" : "falha";
        } catch (PDOException $e) {
            return "falha";
        }
    }
}
