<?php
// Inclui o arquivo de configuração para conectar ao banco com PDO
require_once 'config.php';

// Verifica se o parâmetro "id" foi passado pela URL e se é numérico
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Prepara o comando SQL para deletar o usuário com segurança
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        
        // Executa a instrução passando o ID como parâmetro
        if ($stmt->execute([$id])) {
            // Redireciona para a página inicial com mensagem de sucesso
            header("Location: index.php?msg=Usuário excluído com sucesso!");
            exit;
        } else {
            // Se algo deu errado na execução
            echo "Erro ao excluir o usuário.";
        }
    } catch (PDOException $e) {
        // Em caso de erro de banco, exibe a mensagem
        echo "Erro no banco de dados: " . $e->getMessage();
    }
} else {
    // Se o ID não for passado corretamente, mostra mensagem de erro
    echo "ID inválido.";
}
?>

