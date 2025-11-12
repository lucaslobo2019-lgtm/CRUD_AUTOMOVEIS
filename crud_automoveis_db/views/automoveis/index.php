<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Lista de Automóveis</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body{background:#121212;color:#f5f5f5;font-family:'Segoe UI',sans-serif}
    .navbar{background:#1f1f1f;border-bottom:2px solid #ff4500}
    .navbar-brand{color:#ff4500!important;font-weight:700}
    .container{margin-top:40px}
    th{background:#ff4500;color:#fff}
    tr:nth-child(even){background:#1f1f1f}
    tr:nth-child(odd){background:#181818}
    .btn-primary{background:#ff4500;border:none}
    .titulo{color:#ff7b00;margin-bottom:20px}
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">🚗 CRUD Automóveis</a>
  </div>
</nav>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="titulo"><i class="bi bi-list-ul"></i> Lista de Automóveis</h2>
    <a href="index.php?page=create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Novo Automóvel</a>
  </div>

  <hr style="border-color:#ff4500">

<?php
// Aqui assumimos que o controller já foi criado no index.php
$result = $controller->index();

if ($result instanceof PDOStatement) {
    $automoveis = $result->fetchAll(PDO::FETCH_ASSOC);
} else {
    $automoveis = $result;
}
?>

<?php if (!empty($automoveis)): ?>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="text-center">
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Descrição</th>
          <th>Preço (R$)</th>
          <th>Categoria</th>
          <th style="width:160px">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($automoveis as $auto): ?>
          <tr>
            <td><?= htmlspecialchars($auto['id']) ?></td>
            <td><?= htmlspecialchars($auto['nome'] ?? $auto['modelo'] ?? '') ?></td>
            <td><?= htmlspecialchars($auto['descricao']) ?></td>
            <td><?= number_format($auto['preco'], 2, ',', '.') ?></td>
            <td><?= htmlspecialchars($auto['categoria_nome'] ?? 'Sem categoria') ?></td>
            <td class="text-center">
              <a href="index.php?page=read&id=<?= $auto['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-eye"></i></a>
              <a href="index.php?page=update&id=<?= $auto['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
              <a href="index.php?page=delete&id=<?= $auto['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este automóvel?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div class="alert alert-info mt-3">Nenhum automóvel cadastrado ainda.</div>
<?php endif; ?>

</div>

</body>
</html>
