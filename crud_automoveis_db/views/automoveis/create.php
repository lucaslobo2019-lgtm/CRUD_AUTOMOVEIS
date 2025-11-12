<?php
// create.php - cadastrar novo automóvel

// garantir que $controller e $db existam (caso alguém acesse diretamente)
if (!isset($controller) || !isset($db)) {
    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../../controllers/AutomovelController.php';
    $database = new Database();
    $db = $database->getConnection();
    $controller = new AutomovelController();
}

// se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nome' => $_POST['nome'] ?? '',
        'descricao' => $_POST['descricao'] ?? '',
        'preco' => $_POST['preco'] ?? 0,
        'categoria_id' => $_POST['categoria_id'] ?? null
    ];

    $ok = $controller->create($data);

    if ($ok) {
        header("Location: ../public/index.php");
        exit;
    } else {
        $error_message = "Erro ao cadastrar o automóvel. Verifique os dados e tente novamente.";
    }
}

// carregar categorias diretamente do banco
$catStmt = $db->prepare("SELECT id, nome FROM categorias ORDER BY nome ASC");
$catStmt->execute();
$categorias = $catStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Cadastrar Automóvel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{background:#121212;color:#f5f5f5;font-family:Arial, sans-serif}
    .card{background:#1e1e1e;border-radius:10px;padding:20px;margin:40px auto;max-width:720px;box-shadow:0 8px 24px rgba(0,0,0,0.6)}
    h2{color:#ff7b00;text-align:center;margin-bottom:18px}
    label{color:#cfcfcf;font-weight:600}
    .btn-primary{background:#ff4500;border:none}
    .btn-primary:hover{background:#e63e00}
    .btn-outline{border-color:rgba(255,255,255,0.08);color:#ddd}
</style>
</head>
<body>

<div class="card">
    <h2>🚗 Cadastrar Novo Automóvel</h2>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço (R$)</label>
            <input type="number" name="preco" step="0.01" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria_id" class="form-select" required>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <a href="../public/index.php" class="btn btn-outline">⬅ Voltar</a>
            <button type="submit" class="btn btn-primary">Adicionar Automóvel</button>
        </div>
    </form>
</div>

</body>
</html>
