<?php
// incluir classe conexao
include_once 'Conexao.class.php';
/**
 * Classe Lancamento (Model)
 *
 * Representa a entidade 'lançamento financeiro' e é responsável por todas as interações
 * com a tabela `tb_lancamento` no banco de dados. É a classe central para as operações
 * de CRUD de transações e para a geração de dados para os dashboards.
 * Herda da classe Conexao para obter a conexão com o banco.
 */
class Lancamento extends Conexao
{
    // =================================================================
    // Atributos da classe (correspondem às colunas da tabela)
    // =================================================================
    /** @var int */
    private $id_lanc;
    /** @var int */
    private $id_cad_tipo;
    /** @var int */
    private $id_cad_plano;
    /** @var string */
    private $desc_lanc;
    /** @var string */
    private $data_venc;
    /** @var float */
    private $valor_lanc;
    /** @var int */
    private $id_cad_forma;
    /** @var int|null */
    private $id_cad_banco;
    /** @var int|null */
    private $id_cad_cartao;
    /** @var string|null */
    private $data_rec_pag;
    /** @var int */
    private $id_cad_usuario;

    // =================================================================
    // Getters e Setters
    // =================================================================
    public function getId_lanc()
    {
        return $this->id_lanc;
    }
    public function setId_lanc($value)
    {
        $this->id_lanc = $value;
    }

    public function getId_cad_tipo()
    {
        return $this->id_cad_tipo;
    }
    public function setId_cad_tipo($value)
    {
        $this->id_cad_tipo = $value;
    }

    public function getId_cad_plano()
    {
        return $this->id_cad_plano;
    }
    public function setId_cad_plano($value)
    {
        $this->id_cad_plano = $value;
    }

    public function getDesc_lanc()
    {
        return $this->desc_lanc;
    }
    public function setDesc_lanc($value)
    {
        $this->desc_lanc = $value;
    }

    public function getData_venc()
    {
        return $this->data_venc;
    }
    public function setData_venc($value)
    {
        $this->data_venc = $value;
    }

    public function getValor_lanc()
    {
        return $this->valor_lanc;
    }
    public function setValor_lanc($value)
    {
        $this->valor_lanc = $value;
    }

    public function getId_cad_forma()
    {
        return $this->id_cad_forma;
    }
    public function setId_cad_forma($value)
    {
        $this->id_cad_forma = $value;
    }

    public function getId_cad_banco()
    {
        return $this->id_cad_banco;
    }
    public function setId_cad_banco($value)
    {
        $this->id_cad_banco = $value;
    }

    public function getId_cad_cartao()
    {
        return $this->id_cad_cartao;
    }
    public function setId_cad_cartao($value)
    {
        $this->id_cad_cartao = $value;
    }

    public function getData_rec_pag()
    {
        return $this->data_rec_pag;
    }
    public function setData_rec_pag($value)
    {
        $this->data_rec_pag = $value;
    }

    public function getId_cad_usuario()
    {
        return $this->id_cad_usuario;
    }
    public function setId_cad_usuario($value)
    {
        $this->id_cad_usuario = $value;
    }

    // =================================================================
    // MÉTODOS AUXILIARES
    // =================================================================

    /**
     * Normaliza uma string de valor monetário para o formato decimal padrão (ex: "1234.56").
     * Aceita formatos como "1.234,56", "1234.56", "12,34", "1000".
     *
     * @param string|null $valor O valor a ser normalizado.
     * @return string|null O valor normalizado ou null se a entrada for nula/vazia.
     */
    private function normalizarValor($valor)
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        // Remove espaços e caracteres não numéricos, exceto vírgula, ponto e sinal de menos.
        $valor = preg_replace('/[^\d\.,-]/', '', $valor);

        // Se houver vírgula, assume que é o separador decimal.
        if (strpos($valor, ',') !== false) {
            // Remove pontos de milhar.
            $valor = str_replace('.', '', $valor);
            // Substitui a vírgula decimal por um ponto.
            $valor = str_replace(',', '.', $valor);
        }

        // Formata o número para garantir duas casas decimais, sem separador de milhar.
        return number_format((float) $valor, 2, '.', '');
    }

    // =================================================================
    // MÉTODOS CRUD (INSERIR, CONSULTAR, ALTERAR, EXCLUIR)
    // =================================================================

    /**
     * Insere um novo lançamento no banco de dados.
     *
     * @param int $id_cad_tipo
     * @param int $id_cad_plano
     * @param string $desc_lanc
     * @param string $data_venc
     * @param string $valor_lanc
     * @param int $id_cad_forma
     * @param int|null $id_cad_banco
     * @param int|null $id_cad_cartao
     * @param string|null $data_rec_pag
     * @param int $id_cad_usuario
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function inserirLancamento($id_cad_tipo, $id_cad_plano, $desc_lanc, $data_venc, $valor_lanc, $id_cad_forma, $id_cad_banco, $id_cad_cartao, $data_rec_pag, $id_cad_usuario)
    {
        $this->setId_cad_tipo($id_cad_tipo);
        $this->setId_cad_plano($id_cad_plano);
        $this->setDesc_lanc($desc_lanc);
        $this->setData_venc($data_venc);

        // Normaliza o valor monetário para o formato do banco de dados.
        $this->setValor_lanc($this->normalizarValor($valor_lanc));

        $this->setId_cad_forma($id_cad_forma);

        // Converte valores vazios para NULL para campos opcionais
        $this->setId_cad_banco(empty($id_cad_banco) ? null : $id_cad_banco);
        $this->setId_cad_cartao(empty($id_cad_cartao) ? null : $id_cad_cartao);
        $this->setData_rec_pag(empty($data_rec_pag) ? null : $data_rec_pag);

        $this->setId_cad_usuario($id_cad_usuario);

        $sql = "INSERT INTO tb_lancamento (id_lanc, id_cad_tipo, id_cad_plano, desc_lanc, data_venc, valor_lanc, id_cad_forma, id_cad_banco, id_cad_cartao, data_rec_pag, id_cad_usuario)
                VALUES (NULL, :id_cad_tipo, :id_cad_plano, :desc_lanc, :data_venc, :valor_lanc, :id_cad_forma, :id_cad_banco, :id_cad_cartao, :data_rec_pag, :id_cad_usuario)";
        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_cad_tipo', $this->getId_cad_tipo(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_plano', $this->getId_cad_plano(), PDO::PARAM_INT);
            $query->bindValue(':desc_lanc', $this->getDesc_lanc(), PDO::PARAM_STR);
            $query->bindValue(':data_venc', $this->getData_venc(), PDO::PARAM_STR);
            // O valor é enviado como string, pois o tipo DECIMAL do SQL aceita "1234.56".
            $query->bindValue(':valor_lanc', $this->getValor_lanc(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_forma', $this->getId_cad_forma(), PDO::PARAM_INT);
            // Usa PDO::PARAM_NULL para campos opcionais quando o valor for nulo.
            $query->bindValue(':id_cad_banco', $this->getId_cad_banco(), $this->getId_cad_banco() === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $query->bindValue(':id_cad_cartao', $this->getId_cad_cartao(), $this->getId_cad_cartao() === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $query->bindValue(':data_rec_pag', $this->getData_rec_pag(), $this->getData_rec_pag() === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getId_cad_usuario(), PDO::PARAM_INT);
            $query->execute();
            return true;

        } catch (PDOException $e) {
            // Opcional: registrar o erro em um log para depuração.
            // error_log("Erro ao inserir lançamento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Consulta lançamentos com base em um termo de busca e filtros de data.
     *
     * @param string|null $termo Termo para buscar na descrição, plano, tipo, forma, banco ou cartão.
     * @param int $id_cad_usuario ID do usuário proprietário dos lançamentos.
     * @param int|null $ano Ano para filtrar os lançamentos (pela data de vencimento).
     * @param int|null $mes Mês para filtrar os lançamentos (pela data de vencimento).
     * @return array|false Retorna um array de objetos com os resultados ou false em caso de erro.
     */
    public function consultarLancamento($termo, $id_cad_usuario, $ano = null, $mes = null)
    {
        $this->setId_cad_usuario($id_cad_usuario);

        // Query base com LEFT JOINs para buscar informações de tabelas relacionadas.
        $sql = "
        SELECT
            tl.id_lanc,
            tt.id_cad_tipo, tt.desc_tipo,
            tp.id_cad_plano, tp.desc_plano,
            tl.desc_lanc, tl.data_venc, tl.valor_lanc,
            tf.id_cad_forma, tf.desc_forma,
            tb.id_cad_banco, tb.nome_banco,
            tc.id_cad_cartao, tc.nome_cartao,
            tl.data_rec_pag
        FROM tb_lancamento tl
        LEFT JOIN tb_cad_tipo tt ON tt.id_cad_tipo = tl.id_cad_tipo
        LEFT JOIN tb_cad_plano tp ON tp.id_cad_plano = tl.id_cad_plano
        LEFT JOIN tb_cad_forma tf ON tf.id_cad_forma = tl.id_cad_forma
        LEFT JOIN tb_cad_banco tb ON tb.id_cad_banco = tl.id_cad_banco
        LEFT JOIN tb_cad_cartao tc ON tc.id_cad_cartao = tl.id_cad_cartao
        WHERE tl.id_cad_usuario = :id_cad_usuario
        ";

        // Adiciona filtro de busca textual se um termo for fornecido.
        if (! empty($termo)) {
            $sql .= " AND (
            tl.desc_lanc LIKE :termo OR
            tp.desc_plano LIKE :termo OR
            tt.desc_tipo LIKE :termo OR
            tf.desc_forma LIKE :termo OR
            tb.nome_banco LIKE :termo OR
            tc.nome_cartao LIKE :termo
        )";
        }

        // Adiciona filtro por ano se fornecido.
        if (! empty($ano)) {
            $sql .= " AND YEAR(tl.data_venc) = :ano";
        }

        // Adiciona filtro por mês se fornecido.
        if (! empty($mes)) {
            $sql .= " AND MONTH(tl.data_venc) = :mes";
        }

        // Ordena os resultados pelo ID do lançamento em ordem decrescente (mais recentes primeiro).
        $sql .= " ORDER BY tl.id_lanc DESC";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);

            $query->bindValue(':id_cad_usuario', $this->getId_cad_usuario(), PDO::PARAM_INT);

            // Associa o valor do termo de busca se ele existir.
            if (! empty($termo)) {
                $query->bindValue(':termo', "%$termo%", PDO::PARAM_STR);
            }

            // Associa o valor do ano se ele existir.
            if (! empty($ano)) {
                $query->bindValue(':ano', $ano, PDO::PARAM_INT);
            }

            // Associa o valor do mês se ele existir.
            if (! empty($mes)) {
                $query->bindValue(':mes', $mes, PDO::PARAM_INT);
            }

            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            // error_log("Erro ao consultar lançamento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Altera um lançamento existente no banco de dados.
     *
     * @param int $id_lanc
     * @param int $id_cad_tipo
     * @param int $id_cad_plano
     * @param string $desc_lanc
     * @param string $data_venc
     * @param string $valor_lanc
     * @param int $id_cad_forma
     * @param int|null $id_cad_banco
     * @param int|null $id_cad_cartao
     * @param string|null $data_rec_pag
     * @param int $id_cad_usuario
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function alterarLancamento($id_lanc, $id_cad_tipo, $id_cad_plano, $desc_lanc, $data_venc, $valor_lanc, $id_cad_forma, $id_cad_banco, $id_cad_cartao, $data_rec_pag, $id_cad_usuario)
    {
        $this->setId_lanc($id_lanc);
        $this->setId_cad_tipo($id_cad_tipo);
        $this->setId_cad_plano($id_cad_plano);
        $this->setDesc_lanc($desc_lanc);
        $this->setData_venc($data_venc);

        // Normaliza o valor monetário.
        $this->setValor_lanc($this->normalizarValor($valor_lanc));

        $this->setId_cad_forma($id_cad_forma);
        $this->setId_cad_banco(empty($id_cad_banco) ? null : $id_cad_banco);
        $this->setId_cad_cartao(empty($id_cad_cartao) ? null : $id_cad_cartao);
        $this->setData_rec_pag(empty($data_rec_pag) ? null : $data_rec_pag);
        $this->setId_cad_usuario($id_cad_usuario);

        // A cláusula WHERE inclui o id_cad_usuario para garantir que um usuário não altere dados de outro.
        $sql = "
        UPDATE tb_lancamento
        SET id_cad_tipo   = :id_cad_tipo,
            id_cad_plano  = :id_cad_plano,
            desc_lanc     = :desc_lanc,
            data_venc     = :data_venc,
            valor_lanc    = :valor_lanc,
            id_cad_forma  = :id_cad_forma,
            id_cad_banco  = :id_cad_banco,
            id_cad_cartao = :id_cad_cartao,
            data_rec_pag  = :data_rec_pag
        WHERE id_lanc = :id_lanc
          AND id_cad_usuario = :id_cad_usuario
    ";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_lanc', $this->getId_lanc(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_tipo', $this->getId_cad_tipo(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_plano', $this->getId_cad_plano(), PDO::PARAM_INT);
            $query->bindValue(':desc_lanc', $this->getDesc_lanc(), PDO::PARAM_STR);
            $query->bindValue(':data_venc', $this->getData_venc(), PDO::PARAM_STR);
            $query->bindValue(':valor_lanc', $this->getValor_lanc(), PDO::PARAM_STR);
            $query->bindValue(':id_cad_forma', $this->getId_cad_forma(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_banco', $this->getId_cad_banco(), $this->getId_cad_banco() === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $query->bindValue(':id_cad_cartao', $this->getId_cad_cartao(), $this->getId_cad_cartao() === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $query->bindValue(':data_rec_pag', $this->getData_rec_pag(), $this->getData_rec_pag() === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $query->bindValue(':id_cad_usuario', $this->getId_cad_usuario(), PDO::PARAM_INT);
            $query->execute();
            return true;

        } catch (PDOException $e) {
            // error_log("Erro ao alterar lançamento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Exclui um lançamento do banco de dados.
     *
     * @param int $id_lanc ID do lançamento a ser excluído.
     * @param int $id_cad_usuario ID do usuário proprietário.
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function excluirLancamento($id_lanc, $id_cad_usuario)
    {
        $this->setId_lanc($id_lanc);
        $this->setId_cad_usuario($id_cad_usuario);

        $sql = "DELETE FROM tb_lancamento WHERE id_lanc = :id_lanc AND id_cad_usuario = :id_cad_usuario";
        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_lanc', $this->getId_lanc(), PDO::PARAM_INT);
            $query->bindValue(':id_cad_usuario', $this->getId_cad_usuario(), PDO::PARAM_INT);
            $query->execute();
            return true;

        } catch (PDOException $e) {
            // error_log("Erro ao excluir lançamento: " . $e->getMessage());
            return false;
        }
    }

    // =================================================================
    // MÉTODOS PARA DASHBOARD
    // =================================================================

    /**
     * Obtém o total de receitas agrupado por mês para um determinado ano e usuário.
     *
     * @param int $ano Ano para o filtro.
     * @param int|null $mes Mês opcional para filtrar por um mês específico.
     * @param int $id_usuario ID do usuário.
     * @return array|false Retorna um array de objetos com 'mes' e 'total' ou false em caso de erro.
     */
    public function getReceitasPorMesAno($ano, $mes = null, $id_usuario)
    {
        $sql = "SELECT MONTH(data_venc) as mes, SUM(valor_lanc) as total
            FROM tb_lancamento
            WHERE id_cad_tipo = 1 AND YEAR(data_venc) = :ano AND id_cad_usuario = :usuario";
        // id_cad_tipo = 1 para 'RECEITA'
        if ($mes) {
            $sql .= " AND MONTH(data_venc) = :mes";
        }

        $sql .= " GROUP BY MONTH(data_venc) ORDER BY mes";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':ano', $ano, PDO::PARAM_INT);
            $query->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);
            if ($mes) {
                $query->bindValue(':mes', $mes, PDO::PARAM_INT);
            }

            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Obtém o total de despesas agrupado por mês para um determinado ano e usuário.
     *
     * @param int $ano Ano para o filtro.
     * @param int|null $mes Mês opcional para filtrar por um mês específico.
     * @param int $id_usuario ID do usuário.
     * @return array|false Retorna um array de objetos com 'mes' e 'total' ou false em caso de erro.
     */
    public function getDespesasPorMesAno($ano, $mes = null, $id_usuario)
    {
        $sql = "SELECT MONTH(data_venc) as mes, SUM(valor_lanc) as total
            FROM tb_lancamento
            WHERE id_cad_tipo = 2 AND YEAR(data_venc) = :ano AND id_cad_usuario = :usuario";
        // id_cad_tipo = 2 para 'DESPESA'
        if ($mes) {
            $sql .= " AND MONTH(data_venc) = :mes";
        }

        $sql .= " GROUP BY MONTH(data_venc) ORDER BY mes";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':ano', $ano, PDO::PARAM_INT);
            $query->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);
            if ($mes) {
                $query->bindValue(':mes', $mes, PDO::PARAM_INT);
            }

            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Calcula o valor total de um tipo de lançamento (receita ou despesa) para um período específico.
     *
     * @param int $tipo ID do tipo (1 para receita, 2 para despesa).
     * @param int $ano Ano do período.
     * @param int $mes Mês do período.
     * @param int $id_usuario ID do usuário.
     * @return float O valor total, ou 0 se não houver lançamentos.
     */
    public function getTotalPorTipo($tipo, $ano, $mes, $id_usuario)
    {
        $bd  = $this->conectar();
        $sql = "SELECT SUM(valor_lanc) AS total
            FROM tb_lancamento
            WHERE id_cad_tipo = :tipo
              AND id_cad_usuario = :usuario
              AND YEAR(data_venc) = :ano
              AND MONTH(data_venc) = :mes";

        $stmt = $bd->prepare($sql);
        $stmt->bindValue(':tipo', $tipo, PDO::PARAM_INT);
        $stmt->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
        $stmt->bindValue(':mes', $mes, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return floatval($result->total ?? 0);
    }

    /**
     * Obtém a composição das despesas por categoria (plano de contas) para um período.
     *
     * @param int $ano Ano do período.
     * @param int|null $mes Mês opcional para filtrar.
     * @param int $id_usuario ID do usuário.
     * @return array Retorna um array de objetos com 'categoria' e 'total'.
     */
    public function getComposicaoDespesas($ano, $mes = null, $id_usuario)
    {
        $sql = "SELECT tp.desc_plano as categoria, SUM(valor_lanc) as total
            FROM tb_lancamento tl
            LEFT JOIN tb_cad_plano tp ON tp.id_cad_plano = tl.id_cad_plano
            -- Filtra apenas por despesas (id_cad_tipo = 2)
            WHERE tl.id_cad_tipo = 2 AND YEAR(tl.data_venc) = :ano AND tl.id_cad_usuario = :usuario";
        if ($mes) {
            $sql .= " AND MONTH(tl.data_venc) = :mes";
        }

        $sql .= " GROUP BY tp.desc_plano ORDER BY total DESC";

        try {
            $bd    = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':ano', $ano, PDO::PARAM_INT);
            $query->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);
            if ($mes) {
                $query->bindValue(':mes', $mes, PDO::PARAM_INT);
            }

            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Retorna uma lista de anos únicos nos quais o usuário possui lançamentos.
     *
     * @param int $id_usuario ID do usuário.
     * @return array Um array com os anos.
     */
    public function getAnosExistentes($id_usuario)
    {
        $sql = "SELECT DISTINCT YEAR(data_venc) AS ano
            FROM tb_lancamento
            WHERE id_cad_usuario = :usuario
            ORDER BY ano DESC";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Retorna uma lista de meses (com nome) nos quais o usuário possui lançamentos, opcionalmente filtrado por ano.
     *
     * @param int|null $ano Ano opcional para filtrar os meses.
     * @param int $id_usuario ID do usuário.
     * @return array Um array associativo [numero_mes => nome_mes].
     */
    public function getMesesExistentes($ano = null, $id_usuario)
    {
        $sql = "SELECT DISTINCT MONTH(data_venc) AS mes
            FROM tb_lancamento
            WHERE id_cad_usuario = :usuario";
        if ($ano) {
            $sql .= " AND YEAR(data_venc) = :ano";
        }

        $sql .= " ORDER BY mes ASC";

        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);
        if ($ano) {
            $stmt->bindValue(':ano', $ano, PDO::PARAM_INT);
        }

        $stmt->execute();
        $meses = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Mapeia o número do mês para o nome em português.
        $mapaMeses = [
            1  => 'Janeiro',
            2  => 'Fevereiro',
            3  => 'Março',
            4  => 'Abril',
            5  => 'Maio',
            6  => 'Junho',
            7  => 'Julho',
            8  => 'Agosto',
            9  => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro',
        ];

        $resultado = [];
        foreach ($meses as $m) {
            $resultado[$m] = isset($mapaMeses[$m]) ? $mapaMeses[$m] : $m;
        }

        return $resultado;
    }
}
