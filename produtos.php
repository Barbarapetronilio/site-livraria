<?php
// produtos.php
require_once 'includes/conexao.php';

// Consulta SQL usando as colunas 'autor' e 'sinopse'
$sql = "SELECT p.id_produto, p.nome_produto, p.autor, p.sinopse, p.preco, c.nome_categoria 
        FROM produtos p 
        INNER JOIN categorias c ON p.categoria_id = c.id_categoria
        ORDER BY p.nome_produto";

$stmt = $pdo->query($sql);
$produtos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>A Casa das Páginas | Catálogo</title>
    <link rel="stylesheet" href="/projeto_crud/style.css">
</head>
<body>
    <header>
        <h1>A Casa das Páginas - Catálogo de Livros</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="produtos.php">Catálogo</a>
            <a href="admin/index.php">Área Administrativa</a>
        </nav>
    </header>
    <main>
        <h2>Todos os Livros</h2>
        <?php if (empty($produtos)): ?>
            <p>Nenhum livro disponível no catálogo.</p>
        <?php else: ?>
            <div class="tabela-responsiva">
                <table>
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor(a)</th>
                            <th>Sinopse</th>
                            <th>Preço</th>
                            <th>Gênero</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                        <tr>
                            <td><?= htmlspecialchars($produto['nome_produto']) ?></td>
                            <td><?= htmlspecialchars($produto['autor']) ?></td>
                            <td><?= htmlspecialchars($produto['sinopse']) ?></td>
                            <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                            <td><?= htmlspecialchars($produto['nome_categoria']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
    <footer><p>&copy; Desenvolvido por: Layse Pimenta, Bárbara, Eduardo e Maria Leticia</p></footer>
</body>
</html>