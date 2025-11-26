<?php
// admin/index.php
require_once '../includes/conexao.php';

// Mensagens de feedback
$mensagem = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'cadastro_sucesso') {
        $mensagem = '<p class="mensagem sucesso">Livro cadastrado com sucesso!</p>';
    } elseif ($_GET['status'] == 'edicao_sucesso') {
        $mensagem = '<p class="mensagem sucesso">Livro atualizado com sucesso!</p>';
    } elseif ($_GET['status'] == 'exclusao_sucesso') {
        $mensagem = '<p class="mensagem alerta">Livro excluído com sucesso!</p>';
    } elseif ($_GET['status'] == 'erro_exclusao') {
        $mensagem = '<p class="mensagem erro">Erro ao excluir o livro.</p>';
    }
}

// Consulta SQL para listar produtos, incluindo 'autor' e 'sinopse'
$sql = "SELECT p.id_produto, p.nome_produto, p.autor, p.sinopse, p.preco, c.nome_categoria 
        FROM produtos p 
        INNER JOIN categorias c ON p.categoria_id = c.id_categoria
        ORDER BY p.id_produto DESC";

$stmt = $pdo->query($sql);
$produtos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>A Casa das Páginas | Painel Admin</title>
    <link rel="stylesheet" href="/projeto_crud/style.css"> 
</head>
<body>
    <header>
        <h1>A Casa das Páginas | Painel Admin</h1>
        <nav><a href="../index.php">Voltar para a Home</a></nav>
    </header>
    <main>
        <h2>Lista de Livros Cadastrados</h2>
        <p><a href="inserir.php">Cadastrar Novo Livro</a></p>

        <?= $mensagem ?>

        <?php if (empty($produtos)): ?>
            <p>Nenhum livro cadastrado ainda.</p>
        <?php else: ?>
            <div class="tabela-responsiva">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor(a)</th>
                            <th>Preço</th>
                            <th>Gênero</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                        <tr>
                            <td><?= htmlspecialchars($produto['id_produto']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($produto['nome_produto']) ?></strong>
                                <br>
                                <small>Sinopse: <?= htmlspecialchars(substr($produto['sinopse'], 0, 50)) ?>...</small>
                            </td>
                            <td><?= htmlspecialchars($produto['autor']) ?></td>
                            <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                            <td><?= htmlspecialchars($produto['nome_categoria']) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $produto['id_produto'] ?>">Editar</a> |
                                <a href="excluir.php?id=<?= $produto['id_produto'] ?>" 
                                   onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                            </td>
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