
<?php

require_once "../model/Categoria/Categoria.php";
require_once "../service/CategoriaService.php";

session_start();

header("Content-Type: text/plain; charset=utf-8");

if (!isset($_SESSION["idUsuario"])) {
    http_response_code(401);
    exit("Usuário não autenticado.");
}

$service = new CategoriaService();

try {

    switch ($_SERVER["REQUEST_METHOD"]) {

        case "POST":

            $nomeCategoria = ucfirst(strtolower(trim($_POST["nome"])));

            if (empty($nomeCategoria)) {
                http_response_code(400);
                exit("Nome da categoria inválido.");
            }

            $service->saveCategoria($nomeCategoria);

            http_response_code(201);
            exit("Categoria cadastrada com sucesso.");

        case "GET":

            $id = (int) ($_GET["id"] ?? 0);

            if ($id < 0) {
                http_response_code(400);
                exit("ID inválido.");
            }

            if ($id === 0) {
                $categorias = $service->getAll();
                exit(print_r($categorias, true));
            }

            $categoria = $service->getCategoria($id);

            if ($categoria === null) {
                http_response_code(404);
                exit("Categoria não encontrada.");
            }

            exit($categoria->toArray());

        case "PUT":

            parse_str(file_get_contents("php://input"), $dados);

            $id = (int) ($_GET["id"] ?? 0);

            if ($id <= 0) {
                http_response_code(400);
                exit("ID inválido.");
            }

            $nomeCategoria = trim($dados["nome"] ?? "");

            if (empty($nomeCategoria)) {
                http_response_code(400);
                exit("Nome da categoria inválido.");
            }

            $service->updateCategoria($id, $nomeCategoria);

            http_response_code(200);
            exit("Categoria atualizada com sucesso.");

        case "DELETE":

            parse_str(file_get_contents("php://input"), $dados);

            $id = (int) ($dados["id"] ?? 0);

            if ($id <= 0) {
                http_response_code(400);
                exit("ID inválido.");
            }

            $service->deleteCategoria($id);

            http_response_code(200);
            exit("Categoria excluída com sucesso.");

        default:

            http_response_code(405);
            exit("Método não permitido.");
    }

} catch (Throwable $e) {

    http_response_code(500);
    exit("Erro ao processar categoria." . "\nErro: " . $e->getMessage());
}
