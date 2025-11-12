<?php
// update.php - edição de automóvel
// Este arquivo espera que public/index.php já tenha criado $db e $controller

// verificar se $controller e $db existem (se o usuário acessou esta view diretamente, pode faltar)
if (!isset($controller) || !isset($db)) {
    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../../controllers/AutomovelController.php';
    $database = new Database();
    $db = $database->getConnection();
    $controller = new AutomovelController();
}

// obter id
$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<div style='padding:20px;color:#fff;background:#b02a2a;'>ID não informado.</div>";
    exit;
}

// se submeteu o formulário: processar atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Garantir que o array POST contenha os campos esperados: nome, descricao, preco, categoria_id
    $data = [
        'nome' => $_POST['nome'] ?? '',
        'descricao' => $_POST['descricao'] ?? '',
        'preco' => $_POST['preco'] ?? 0,
        'categoria_id' => $_POST['categoria_id'] ?? null,
        'id' => $id
    ];

    // chame o controller (assinatura: update($id, $data) ou update($data) dependendo da sua versão)
    // Aqui usamos a versão que espera (id, data)
    $ok = $controller->update($id, $data);

    if ($ok) {
        // redireciona pra lista com mensagem simples
        header("Location: ../public/index.php");
        exit;
    } else {
        $error_message = "Erro ao atualizar o automóvel. Verifique os dados e tente novamente.";
    }
}

// carregar dados atuais do automóvel (controller->show retorna o objeto Automovel)
$automovel = $controller->show($id);

// carregar categorias diretamente (usa $db já disponível)
$catStmt = $db->prepare("SELECT id, nome FROM categorias ORDER BY nome ASC");
$catStmt->execute();
$categorias = $catStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Editar Automóvel</title>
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
    <h2>✏️ Editar Automóvel</h2>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($automovel->nome ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="4"><?= htmlspecialchars($automovel->descricao ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço (R$)</label>
            <input type="number" name="preco" step="0.01" class="form-control" required value="<?= htmlspecialchars($automovel->preco ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria_id" class="form-select" required>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $cat): 
                    $sel = (isset($automovel->categoria_id) && $automovel->categoria_id == $cat['id']) ? 'selected' : '';
                ?>
                    <option value="<?= $cat['id'] ?>" <?= $sel ?>><?= htmlspecialchars($cat['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <a href="../public/index.php" class="btn btn-outline">⬅ Voltar</a>
            <button type="submit" class="btn btn-primary">Salvar alterações</button>
        </div>
    </form>
</div>

</body>
</html>
