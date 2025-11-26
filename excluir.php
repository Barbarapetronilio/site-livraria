<?php
// admin/excluir.php
require_once '../includes/conexao.php';

$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id_produto) {
    try {
        // SQL para DELETE
        $sql = "DELETE FROM produtos WHERE id_produto = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id_produto]);

        header("Location: index.php?status=exclusao_sucesso");
        exit;
        
    } catch (\PDOException $e) {
        // Se houver erro (por exemplo, chave estrangeira), redireciona com erro
        header("Location: index.php?status=erro_exclusao");
        exit;
    }
} else {
    // Redireciona se o ID não for válido
    header("Location: index.php");
    exit;
}
?>