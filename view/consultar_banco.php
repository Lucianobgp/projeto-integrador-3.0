<?php
    // consultar_banco.php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    global $resultado_consulta, $objController;

    // ==============================
    // Mostrar mensagem via PRG (Post/Redirect/Get)
    // ==============================
    if (isset($_GET['msg'])) {
        switch ($_GET['msg']) {
            case 'cadastrado':
                $objController->mostrarMensagem("Banco cadastrado com sucesso!");
                break;

            case 'alterado':
                $objController->mostrarMensagem("Banco alterado com sucesso!");
                break;

            case 'excluido':
                $objController->mostrarMensagem("Banco excluído com sucesso!");
                break;

            case 'erro_em_uso':
                $objController->mostrarMensagem("Este banco não pode ser excluído pois está sendo utilizado por um ou mais lançamentos.");
                break;

            case 'nenhum_resultado':
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var myModal = new bootstrap.Modal(document.getElementById('modalAvisoConsulta'));
                        myModal.show();
                    });
                </script>";
                break;

            default:
                // opcional: mensagem genérica ou ignorar
                break;
        }
    }

    // Prepara os dados da tabela
    $dados_bancos = is_array($resultado_consulta) ? $resultado_consulta : [];
?>
<!doctype html>
<html lang="pt-br">

<head>
    <title>Consulta de Bancos</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP E ICONES -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.min.css">

    <!-- CSS PERSONALIZADO -->
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/banco_cns.css">
</head>

<body class="consulta-banco">
    <?php include 'menu.php'; ?>

    <div class="main-content consulta-main">
        <div class="content-wrapper consulta-content">
            <div class="card consulta-card">
                <div class="card-header consulta-card-header text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-bank"></i>
                        <span>Consulta de Bancos</span>
                    </h4>
                </div>

                <div class="search-box consulta-search-box">
                    <form method="post" action="index.php" class="row g-3 align-items-center">
                        <div class="col-md-8">
                            <input type="text" name="nome_banco" class="form-control" placeholder="Pesquisar bancos...">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" name="consultar_banco" class="btn btn-pesquisar consulta-pesquisar w-100">
                                <i class="bi bi-search"></i> Pesquisar
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive consulta-table-responsive">
                    <?php if (count($dados_bancos) > 0): ?>
                        <table id="listar-banco" class="table table-striped table-bordered consulta-table" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-center">Banco</th>
                                    <th class="text-center">Agência</th>
                                    <th class="text-center">Conta</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dados_bancos as $banco): ?>
                                <tr>
                                    <td class="text-center"><?php echo htmlspecialchars($banco->nome_banco ?? $banco['nome_banco'] ?? '') ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($banco->num_agencia ?? $banco['num_agencia'] ?? '') ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($banco->num_conta ?? $banco['num_conta'] ?? '') ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-primary btn-action consulta-btn-action"
                                            data-bs-toggle="modal"
                                            data-bs-target="#alterar_banco<?php echo $banco->id_cad_banco ?? $banco['id_cad_banco'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-action consulta-btn-action"
                                            data-bs-toggle="modal"
                                            data-bs-target="#excluir_banco<?php echo $banco->id_cad_banco ?? $banco['id_cad_banco'] ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <?php
                                    // Modais de alterar e excluir
                                    $objController->modal_alterar_banco(
                                        $banco->id_cad_banco ?? $banco['id_cad_banco'],
                                        $banco->nome_banco ?? $banco['nome_banco'],
                                        $banco->num_agencia ?? $banco['num_agencia'],
                                        $banco->num_conta ?? $banco['num_conta']
                                    );
                                    $objController->modal_excluir_banco(
                                        $banco->id_cad_banco ?? $banco['id_cad_banco'],
                                        $banco->nome_banco ?? $banco['nome_banco']
                                    );
                                ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert text-center mx-3 mt-2" style="background-color: #7c3aed; color: #ffd700;">Nenhum registro encontrado. Refine sua busca ou <a href="index.php?pagina=inserir_banco" class="alert-link" style="color: #fff; text-decoration: underline;">adicione um novo banco</a>.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        if ($('#listar-banco').length && $('#listar-banco tbody tr').length > 0) {
            var tabela = $('#listar-banco').DataTable({
                lengthMenu: [5, 10],
                pageLength: 5,
                order: [],
                dom: 't<"bottom"ip>',
                language: {
                    emptyTable: "Nenhum registro encontrado na tabela",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros no total)",
                    lengthMenu: "Exibir _MENU_ resultados por página",
                    paginate: { next: "Próximo", previous: "Anterior" }
                }
            });

            $('input[name="nome_banco"]').on('keyup', function() {
                tabela.search(this.value).draw();
            });
        }
    });
    </script>
</body>
</html>
