<?php
include 'config.php'; //Inclusão do arquivo config.php para ligação com o banco

$busca = $_GET['busca'] ?? '';   //usei get para a busca do campo nome e email
$pagina = $_GET['pagina'] ?? 1;  // usei para pegar o numero da pagina 
$limite = 5;                        //definição de paginação
$offset = ($pagina - 1) * $limite;

// Contagem total
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE nome LIKE ? OR email LIKE ?");
$stmt->execute(["%$busca%", "%$busca%"]);
$total = $stmt->fetchColumn();
$totalPaginas = ceil($total / $limite);

// Busca paginada
$stmt = $pdo->prepare("SELECT * FROM users WHERE nome LIKE ? OR email LIKE ? LIMIT $limite OFFSET $offset");
$stmt->execute(["%$busca%", "%$busca%"]);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD PHP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function confirmarExclusao() {
            return confirm('Tem certeza que deseja excluir este usuário?');
        }
    </script>
</head>
<body class="container mt-4">
    <h1>Usuários</h1>

    <form class="d-flex mb-3" method="GET">
        <input type="text" name="busca" class="form-control me-2" placeholder="Buscar por nome ou email" value="<?= htmlspecialchars($busca) ?>">
        <button class="btn btn-primary">Buscar</button>
    </form>

    <a href="create.php" class="btn btn-success mb-3">Novo Usuário</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Nome</th><th>Email</th><th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['nome']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="delete.php?id=<?= $user['id'] ?>" onclick="return confirmarExclusao()" class="btn btn-danger btn-sm">Excluir</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

    <!-- Paginação -->
    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $i ?>&busca=<?= urlencode($busca) ?>"><?= $i ?></a>
                </li>
            <?php endfor ?>
        </ul>
    </nav>
</body>
</html>
