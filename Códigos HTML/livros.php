<?php

require_once __DIR__ . '/../PHP/conexao.php';

try {

    $sql = "SELECT * FROM livros ORDER BY id DESC";

    $stmt = $pdo->query($sql);

    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log($e->getMessage());

    die("Erro ao consultar os livros.");

}

?>

<!doctype html>
<html>

<head>
	<meta charset="utf-8">
	<title>Livros Cadastrados</title>

	<link rel="stylesheet" href="../CSS/estilo.css" type="text/css">
	<link rel="shortcut icon" href="../Imagens/Book.png" type="imagem/x-icon" /> <!-- Ajeitar essa parte -->

</head>

<body>
	<div id="cabecalho">
		<div id="texto_titulo">
			Livros Cadastrados
		</div>
		<center>
			<a href="home.html">
                <button class="btn success" type="button">Home</button>
            </a>

            <a href="cadastrar.html">
                <button class="btn info" type="button">Cadastrar Livros</button>
            </a>

            <a href="livros.php">
                <button class="btn warning" type="button">Livros Cadastrados</button>
            </a>

            <a href="consultar.html">
                <button class="btn danger" type="button">Consultar</button>
            </a>

            <a href="sobre.html">
                <button class="btn default" type="button">Sobre</button>
            </a>
		</center>
	</div>

	<div id="conteudo">

		<div id="texto_conteudo">
			<h2>Acervo da Biblioteca</h2>

			<p>Aqui serão apresentados os livros cadastrados na biblioteca</p>

			<p>Os livros poderão ser organizados por título, autor e gênero</p>

		</div>

		<?php if (count($livros) > 0): ?>

    <?php foreach ($livros as $livro): ?>

        <div class="livro">

            <?php if (!empty($livro["imagem"])): ?>
                <img
                    src="<?php echo htmlspecialchars($livro["imagem"]); ?>"
                    alt="Capa de <?php echo htmlspecialchars($livro["titulo"]); ?>"
                    width="150"
                >
            <?php endif; ?>

            <h3><?php echo htmlspecialchars($livro["titulo"]); ?></h3>

            <p><strong>Autor:</strong>
                <?php echo htmlspecialchars($livro["autor"]); ?>
            </p>

            <p><strong>Gênero:</strong>
                <?php echo htmlspecialchars($livro["categoria"] ?? "Não informado"); ?>
            </p>

            <p><strong>ISBN:</strong>
                <?php echo htmlspecialchars($livro["isbn"] ?? "Não informado"); ?>
            </p>

            <p><strong>Quantidade:</strong>
                <?php echo htmlspecialchars($livro["quantidade"]); ?>
            </p>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>Nenhum livro cadastrado ainda.</p>

<?php endif; ?>


	</div>

	<div id="rodape">
		<div id="texto_rodape">
			<footer>
				<p>&copy; 2026 Biblioteca. Todos os direitos reservados.</p>
			</footer>
		</div>
	</div>
</body>

</html>
