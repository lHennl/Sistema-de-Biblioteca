<?php

require_once __DIR__ . '/conexao.php';

$titulo = trim($_POST["titulo"] ?? "");
$autor = trim($_POST["autor"] ?? "");
$isbn = trim($_POST["isbn"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");

$quantidade = 1;
$caminhoImagem = null;

if ($titulo === "" || $autor === "") {
    die("Preencha o título e o autor do livro.");
}

// Verificar se uma imagem foi enviada
if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["imagem"]["error"] !== UPLOAD_ERR_OK) {
        die("Erro ao enviar a imagem.");
    }

    if ($_FILES["imagem"]["size"] > 5 * 1024 * 1024) {
        die("A imagem deve ter no máximo 5 MB.");
    }

    $tiposPermitidos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipo = $finfo->file($_FILES["imagem"]["tmp_name"]);

    if (!isset($tiposPermitidos[$tipo])) {
        die("Formato inválido. Use JPG, PNG ou WEBP.");
    }

    $nomeImagem = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipo];

    $pasta = __DIR__ . '/../Imagens/capas/';

    if (!is_dir($pasta)) {
        mkdir($pasta, 0755, true);
    }

    if (!move_uploaded_file($_FILES["imagem"]["tmp_name"], $pasta . $nomeImagem)) {
        die("Não foi possível salvar a imagem.");
    }

    $caminhoImagem = "../Imagens/capas/" . $nomeImagem;
}

try {

    $sql = "INSERT INTO livros
    (titulo, autor, isbn, categoria, quantidade, imagem)
    VALUES
    (:titulo, :autor, :isbn, :categoria, :quantidade, :imagem)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":titulo" => $titulo,
        ":autor" => $autor,
        ":isbn" => $isbn !== "" ? $isbn : null,
        ":categoria" => $categoria !== "" ? $categoria : null,
        ":imagem" => $caminhoImagem
    ]);

    echo "Livro cadastrado com sucesso!";

} catch (PDOException $e) {

    error_log($e->getMessage());
    echo "Não foi possível cadastrar o livro.";

}

?>
