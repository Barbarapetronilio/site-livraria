<?php
// admin/editar.php
require_once '../includes/conexao.php'; 

// --- 1. CONFIGURAÇÕES INICIAIS E BUSCA DE DADOS ---

$sql_categorias = "SELECT id_categoria, nome_categoria FROM categorias ORDER BY nome_categoria";
$stmt_categorias = $pdo->query($sql_categorias);
$categorias = $stmt_categorias->fetchAll();

$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$produto = false; 

// Carrega os dados atuais do livro (usando 'sinopse' e 'autor' no SELECT)
if ($id_produto) {
    $sql_produto = "SELECT id_produto, nome_produto, autor, sinopse, preco, categoria_id 
                    FROM produtos 
                    WHERE id_produto = :id";
    $stmt_produto = $pdo->prepare($sql_produto);
    $stmt_produto->execute([':id' => $id_produto]);
    $produto = $stmt_produto->fetch();
    
    if (!$produto) {
        header("Location: index.php?status=produto_nao_encontrado");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}

// --- 2. LÓGICA DE PROCESSAMENTO DO FORMULÁRIO (UPDATE) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_nome = filter_input(INPUT_POST, 'nome_produto', FILTER_SANITIZE_SPECIAL_CHARS);
    $novo_autor = filter_input(INPUT_POST, 'autor', FILTER_SANITIZE_SPECIAL_CHARS); 
    $nova_sinopse = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS); 
    $novo_preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
    $nova_categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);

    // Validação
    if ($novo_nome && $novo_autor && $novo_preco !== false && $nova_categoria_id !== false && $novo_preco > 0) {
        
        // Consulta SQL para UPDATE usando as colunas 'autor' e 'sinopse'
        $sql_update = "UPDATE produtos SET 
                            nome_produto = :nome, 
                            autor = :autor,  
                            sinopse = :sinopse, 
                            preco = :preco, 
                            categoria_id = :categoria_id 
                       WHERE id_produto = :id";
        
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([
            ':nome' => $novo_nome,
            ':autor' => $novo_autor,
            ':sinopse' => $nova_sinopse,
            ':preco' => $novo_preco,
            ':categoria_id' => $nova_categoria_id,
            ':id' => $id_produto 
        ]);
        
        header("Location: index.php?status=edicao_sucesso");
        exit;
    } else {
        $mensagem_erro = "Erro: Dados inválidos ou incompletos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>A Casa das Páginas | Editar Livro</title>
    <link rel="stylesheet" href="/projeto_crud/style.css">
    <script src="/projeto_crud/script.js" defer></script> 
</head>
<body>
    <header>
        <h1>A Casa das Páginas | Painel Admin</h1>
        <nav><a href="index.php">Voltar para a Lista</a></nav>
    </header>
    <main>
        <h2>Editar Livro: <?= htmlspecialchars($produto['nome_produto']) ?></h2>
        <?php if (isset($mensagem_erro)): ?>
            <p class="mensagem erro"><?= $mensagem_erro ?></p>
        <?php endif; ?>
        
        <form action="editar.php?id=<?= $produto['id_produto'] ?>" method="post" id="form-cadastro">
            
            <label for="nome_produto">Título do Livro:</label>
            <input type="text" name="nome_produto" id="nome_produto" 
                   value="<?= htmlspecialchars($produto['nome_produto']) ?>" required>
            
            <label for="autor">Autor(a):</label>
            <input type="text" name="autor" id="autor_produto" 
                   value="<?= htmlspecialchars($produto['autor']) ?>" required>
            
            <label for="descricao">Sinopse:</label>
            <textarea name="descricao" id="descricao"><?= htmlspecialchars($produto['sinopse']) ?></textarea>
            
            <label for="preco">Preço (R$):</label>
            <input type="number" name="preco" id="preco" step="0.01" min="0" 
                   value="<?= htmlspecialchars($produto['preco']) ?>" required>
            
            <label for="categoria_id">Gênero/Categoria:</label>
            <select name="categoria_id" id="categoria_id" required>
                <option value="">Selecione um Gênero</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= $categoria['id_categoria'] ?>"
                        <?php 
                        if ($categoria['id_categoria'] == $produto['categoria_id']) {
                            echo 'selected';
                        }
                        ?>>
                        <?= htmlspecialchars($categoria['nome_categoria']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit">Salvar Alterações</button>
        </form>
    </main>
    <footer><p>&copy; Desenvolvido por: Layse Pimenta, Bárbara, Eduardo e Maria Leticia</p></footer>
</body>
</html>