<?php
// incluir classe conexão
include_once 'Conexao.class.php';
/**
 * Classe Bandeira (Model)
 *
 * Representa a entidade 'bandeira de cartão' e é responsável por todas as interações
 * com a tabela `tb_cad_bandeira` no banco de dados.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Bandeira extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    private $id_cad_band;
    private $nome_band;
    private $id_cad_usuario;

    // =================================================================
    // Getters e Setters para os atributos
    // =================================================================
    public function getIdCadBand()
    {
        return $this->id_cad_band;
    }

    public function setIdCadBand($id_cad_band)
    {
        $this->id_cad_band = $id_cad_band;
    }

    public function getNomeBand()
    {
        return $this->nome_band;
    }

    public function setNomeBand($nome_band)
    {
        $this->nome_band = $nome_band;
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
    // Método para INSERIR uma nova bandeira no banco de dados.
    // =================================================================
    /**
     * @param string $nome_band Nome da bandeira.
     * @param int $id_cad_usuario ID do usuário proprietário do registro.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function inserirBandeira($nome_band, $id_cad_usuario)
    {
        // setar os atributos
        $this->setNomeBand(mb_strtoupper($nome_band, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // montar query
        $sql = "INSERT INTO tb_cad_bandeira (id_cad_band, nome_band, id_cad_usuario)
                VALUES (NULL, :nome_band, :id_cad_usuario)";

        // Bloco try-catch para tratamento de erros.
        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':nome_band', $this->getNomeBand(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            return true;

        } catch (PDOException $e) {
            // Em caso de erro, retorna false. Opcional: registrar o erro em um log.
            // error_log("Erro ao inserir bandeira: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para CONSULTAR bandeiras no banco de dados.
    // =================================================================
    /**
     * @param string|null $nome_band Nome da bandeira para filtrar (opcional).
     * @param int $id_cad_usuario ID do usuário para filtrar os resultados.
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarBandeira($nome_band, $id_cad_usuario)
    {
        $this->setNomeBand($nome_band);
        $this->setIdCadUsuario($id_cad_usuario);

        $sql = "SELECT * FROM tb_cad_bandeira WHERE true";

        // Adiciona filtro por nome se fornecido.
        if ($this->getNomeBand() != null) {
            $sql .= " AND nome_band LIKE :nome_band";
        }

        $sql .= " AND id_cad_usuario = :id_cad_usuario";
        $sql .= " ORDER BY nome_band";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            if ($this->getNomeBand() != null) {
                $this->setNomeBand("%" . $nome_band . "%");
                $query->bindValue(':nome_band', $this->getNomeBand(), PDO::PARAM_STR);
            }

            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            // error_log("Erro ao consultar bandeira: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para ALTERAR uma bandeira existente no banco de dados.
    // =================================================================
    /**
     * @param int $id_cad_band ID da bandeira a ser alterada.
     * @param string $nome_band Novo nome da bandeira.
     * @param int $id_cad_usuario ID do usuário proprietário do registro.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarBandeira($id_cad_band, $nome_band, $id_cad_usuario)
    {
        // setar atributos
        $this->setIdCadBand($id_cad_band);
        $this->setNomeBand(mb_strtoupper($nome_band, 'UTF-8'));
        $this->setIdCadUsuario($id_cad_usuario);

        // A cláusula WHERE inclui o id_cad_usuario para garantir que um usuário não altere dados de outro.
        $sql = "UPDATE tb_cad_bandeira
                SET nome_band = :nome_band
                WHERE id_cad_band = :id_cad_band
                AND id_cad_usuario = :id_cad_usuario";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_band', $this->getIdCadBand(), PDO::PARAM_INT);
            $query->bindValue(':nome_band', $this->getNomeBand(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            return true;

        } catch (PDOException $e) {
            // error_log("Erro ao alterar bandeira: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // Método para EXCLUIR uma bandeira do banco de dados.
    // =================================================================
    /**
     * @param int $id_cad_band ID da bandeira a ser excluída.
     * @param int $id_cad_usuario ID do usuário proprietário do registro.
     * @return string Retorna "sucesso", "em_uso" ou "falha".
     */
    public function excluirBandeira($id_cad_band, $id_cad_usuario)
    {
        $this->setIdCadBand($id_cad_band);
        $this->setIdCadUsuario($id_cad_usuario);

        try {
            $bd = $this->conectar();

            // Passo 1: Verificar se a bandeira está em uso por algum cartão para manter a integridade referencial.
            $sqlVerifica   = "SELECT COUNT(*) as total FROM tb_cad_cartao WHERE id_cad_band = :id_cad_band AND id_cad_usuario = :id_cad_usuario";
            $queryVerifica = $bd->prepare($sqlVerifica);
            $queryVerifica->bindValue(':id_cad_band', $this->getIdCadBand(), PDO::PARAM_INT);
            $queryVerifica->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $queryVerifica->execute();
            $resultado = $queryVerifica->fetch(PDO::FETCH_OBJ);

            if ($resultado && $resultado->total > 0) {
                // Retorna um status específico para o Controller tratar a mensagem para o usuário.
                return "em_uso";
            }

            // Passo 2: Se não estiver em uso, prosseguir com a exclusão.
            $sql = "DELETE FROM tb_cad_bandeira
                    WHERE id_cad_band = :id_cad_band
                    AND id_cad_usuario = :id_cad_usuario";

            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_band', $this->getIdCadBand(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_usuario', $this->getIdCadUsuario(), PDO::PARAM_INT);
            $query->execute();

            // Verifica se alguma linha foi de fato excluída
            if ($query->rowCount() > 0) {
                return "sucesso";
            }
            return "falha"; // Nenhuma linha foi afetada (ex: ID não existia ou não pertencia ao usuário).

        } catch (PDOException $e) {
            // error_log("Erro ao excluir bandeira: " . $e->getMessage());
            return "falha";
        }
    }
}
