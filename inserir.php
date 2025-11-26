<?php
// admin/inserir.php
require_once '../includes/conexao.php';

// 1. Lógica para buscar as categorias
$sql_categorias = "SELECT id_categoria, nome_categoria FROM categorias ORDER BY nome_categoria";
$stmt_categorias = $pdo->query($sql_categorias);
$categorias = $stmt_categorias->fetchAll();

$mensagem = ''; 

// 2. Lógica para Processar o Formulário (INSERT - CREATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Captura e sanitiza os dados do POST (usando 'sinopse' como variável)
    $nome = filter_input(INPUT_POST, 'nome_produto', FILTER_SANITIZE_SPECIAL_CHARS);
    $autor = filter_input(INPUT_POST, 'autor', FILTER_SANITIZE_SPECIAL_CHARS); 
    $sinopse = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS); 
    $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
    $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);

    // Validação básica
    if ($nome && $autor && $preco !== false && $categoria_id !== false && $preco > 0) {
        
        try {
            // Consulta SQL para INSERT usando as colunas 'autor' e 'sinopse'
            $sql = "INSERT INTO produtos (nome_produto, autor, sinopse, preco, categoria_id) 
                    VALUES (:nome, :autor, :sinopse, :preco, :categoria_id)";
            
            $stmt = $pdo->prepare($sql);
            
            // Executa a inserção
            $stmt->execute([
                ':nome' => $nome,
                ':autor' => $autor,
                ':sinopse' => $sinopse,
                ':preco' => $preco,
                ':categoria_id' => $categoria_id
            ]);
            
            // Redireciona para a página principal com mensagem de sucesso
            header("Location: index.php?status=cadastro_sucesso");
            exit;
            
        } catch (\PDOException $e) {
            $mensagem = '<p class="mensagem erro">Erro ao cadastrar: ' . $e->getMessage() . '</p>';
        }
    } else {
        $mensagem = '<p class="mensagem alerta">Por favor, preencha todos os campos obrigatórios corretamente.</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>A Casa das Páginas | Cadastrar Livro</title>
    <link rel="stylesheet" href="/projeto_crud/style.css">
    <script src="/projeto_crud/script.js" defer></script> 
</head>
<body>
    <header>
        <h1>A Casa das Páginas | Painel Admin</h1>
        <nav><a href="index.php">Voltar para a Lista</a></nav>
    </header>
    <main>
        <h2>Cadastrar Novo Livro</h2>
        <?= $mensagem ?>
        
        <form action="inserir.php" method="post" id="form-cadastro">
            
            <label for="nome_produto">Título do Livro:</label>
            <input type="text" name="nome_produto" id="nome_produto" required>

            <label for="autor">Autor(a):</label>
            <input type="text" name="autor" id="autor_produto" required>
            
            <label for="descricao">Sinopse:</label>
            <textarea name="descricao" id="descricao"></textarea>
            
            <label for="preco">Preço (R$):</label>
            <input type="number" name="preco" id="preco" step="0.01" min="0" required>
            
            <label for="categoria_id">Gênero/Categoria:</label>
            <select name="categoria_id" id="categoria_id" required>
                <option value="">Selecione um Gênero</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= $categoria['id_categoria'] ?>">
                        <?= htmlspecialchars($categoria['nome_categoria']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit">Cadastrar Livro</button>
        </form>
    </main>
    <footer><p>&copy; Desenvolvido por: Layse Pimenta, Bárbara, Eduardo e Maria Leticia</p></footer>
</body>
</html>