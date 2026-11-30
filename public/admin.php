<?php

session_start();

if (!$_SESSION["isAdmin"]) {
    header("Location: index.php");
    exit();
}

require "../service/FinancaService.php";
require "../service/CategoriaService.php";

$financaService = new FinancaService();
$categoriaService = new CategoriaService();
$categorias = $categoriaService->getAll();
?> 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Administrativa</title>
    <link rel="stylesheet" href="resources/css/admin.css">
    <link rel="stylesheet" href="resources/css/index.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="resources/js/usuario.js" defer></script>
    <script src="resources/js/admin.js" defer></script>
    <script src="resources/js/requerimento.js" defer></script>
    <script src="resources/js/credito.js" defer></script>
</head>
<body>
    <header>
        <div class="saldo">
                <span>Saldo atual</span>
                <h2 id="saldo"><?=$financaService->getSaldo();?></h2>
        </div>
        <div>
            <?= (isset($_SESSION["isAdmin"]) && $_SESSION["isAdmin"]) ? "<a href='index.php' class='botao_admin'>Movimentações Financeiras</a>" : ""?>
            <?= isset($_SESSION["idUsuario"]) ? "<a href='logout.php' class='botao_logout' id='logout'>Logout</a>" : "<a href='login.php' class='botao_entrar'>Entrar</a>"?>
        </div>
    </header>



    <section class="requerimentos">
         <h2>Requerimentos</h2>


        <dialog id="janelaRequerimentos">
            <div class="modal-header">
                <h2>Adicionar requerimento</h2>
                <button type="button" class="fechar-modal" id="fecharModal">&times;</button>
            </div>

            <form id="formRequerimentos">

                <div class="campo">
                    <label for="descricao">Descrição:</label>
                    <input type="text" name="descricao" id="descricao" required>
                </div>

                <div class="campo">
                    <label for="categoria_mov">Categoria:</label>
                    <select name="categoria_mov" id="categoria_mov" required>
                        <option value="">Selecione</option>
                        <?php foreach ($categorias as $categoria) {
                            echo '<option value="'.$categoria['id'].'">'.$categoria['nome'].'</option>';
                        }?>
                    </select>
                </div>

                <div class="campo">
                    <label for="valor">Valor:</label>
                    <input type="number" name="valor" id="valor" min="0.01" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="data">Data:</label>
                    <input type="date" name="data" id="data" required>
                </div>
                <input type="hidden" name="idUsuario" value="<?= $_SESSION["idUsuario"] ?? null ?>">

                <div class="modal-botoes">
                    <button type="submit">Enviar requerimento</button>
                    <button type="button" id="cancelarModal">Cancelar</button>
                </div>

            </form>
        </dialog>

        <dialog id="janelaCreditos">
            <div class="modal-header">
                <h2>Adicionar crédito</h2>
                <button type="button" class="fechar-modal" id="fecharModal">&times;</button>
            </div>

            <form id="formCreditos">

                <div class="campo">
                    <label for="descricao">Descrição:</label>
                    <input type="text" name="descricao" id="descricao_cred" required>
                </div>
                <div class="campo">
                    <label for="categoria_cred">Categoria:</label>
                    <select name="categoria_cred" id="categoria_cred" required>
                        <option value="">Selecione</option>
                        <?php foreach ($categorias as $categoria) {
                            echo '<option value="'.$categoria['id'].'">'.$categoria['nome'].'</option>';
                        }?>
                    </select>
                </div>
                <div class="campo">
                    <label for="valor">Valor:</label>
                    <input type="number" name="valor_cred" id="valor_cred" min="0.01" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="data">Data:</label>
                    <input type="date" name="data_cred" id="data_cred" required>
                </div>
                <input type="hidden" name="idUsuario_cred" value="<?= $_SESSION["idUsuario"] ?? null ?>">

                <div class="modal-botoes">
                    <button type="submit">Enviar credito</button>
                    <button type="button" id="cancelarModal">Cancelar</button>
                </div>
            </form>
        </dialog>



        <div class="filtros">

            <div class="filtro-periodo">
                <label for="data_inicio">De:</label>
                <input type="date" id="data_inicio">

                <label for="data_fim">Até:</label>
                <input type="date" id="data_fim">
            </div>
            <label for="categoria">Categoria: </label>
             <select id="categoria">
                 <option value="0" selected>Todos</option>
                 <?php foreach ($categorias as $categoria) {
                     echo '<option value="'.$categoria['id'].'">'.$categoria['nome'].'</option>';
                 }?>
             </select>

            <button id="botao_filtrar">Filtrar</button>

            <?= isset($_SESSION["isAdmin"]) ? "<button id='adicionar_requerimento'>Adicionar Requerimento</button>" : ""?>
            <?= isset($_SESSION["isAdmin"]) ? "<button id='adicionar_credito'>Adicionar Crédito</button>" : ""?>
        </div>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Valor</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody id="tabela-requerimentos">
        </tbody>
    </table>

    </section>
</body>
</html>
