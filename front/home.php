<?php
require __DIR__ . "/../conexao.php";

// Buscar voluntários (usar nome real do id na tabela)
$voluntarios_error = null;
try {
  $stmt = $pdo->query("SELECT * FROM voluntarios ORDER BY id_voluntarios DESC");
  $voluntarios = $stmt->fetchAll();
} catch (Exception $e) {
  $voluntarios = [];
  $voluntarios_error = $e->getMessage();
}

// Buscar pcd (usar nome real do id na tabela)
$pcds_error = null;
try {
  $stmt = $pdo->query("SELECT * FROM pcd ORDER BY id_auxiliados DESC");
  $pcds = $stmt->fetchAll();
} catch (Exception $e) {
  $pcds = [];
  $pcds_error = $e->getMessage();
}

$voluntarios_count = is_array($voluntarios) ? count($voluntarios) : 0;
$pcds_count = is_array($pcds) ? count($pcds) : 0;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - App UFRB</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <main class="container py-4">
    <div class="text-center mb-4">
      <!-- <h3 class="brand home-titulo">App UFRB</h3> -->
      <div class="d-flex justify-content-center mb-3">
        <div class="d-flex gap-2">
          <a href="cadastrar-pcd.php" class="btn btn-success">Cadastrar PCD</a>
          <a href="cadastrar-voluntario.php" class="btn btn-primary">Cadastrar Voluntário</a>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-12 mb-3">
        <div class="alert alert-secondary small" role="alert">
          Contagem voluntários: <?= htmlspecialchars((string)$voluntarios_count) ?>
          &nbsp;|&nbsp; Contagem PCD: <?= htmlspecialchars((string)$pcds_count) ?>
          <?php if ($voluntarios_error): ?>
            <br>Erro voluntários: <?= htmlspecialchars($voluntarios_error) ?>
          <?php endif; ?>
          <?php if ($pcds_error): ?>
            <br>Erro PCD: <?= htmlspecialchars($pcds_error) ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Voluntários (esquerda) -->
      <div class="col-12 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header bg-primary text-white">Voluntários</div>
          <div class="card-body">
            <?php if (!empty($voluntarios)): ?>
              <div class="list-group">
                <?php foreach ($voluntarios as $v): ?>
                  <div class="list-group-item">
                    <h5 class="mb-1"><?= htmlspecialchars($v['nome'] ?? $v['nome'] ?? '') ?></h5>
                    <p class="mb-1 small">E-mail: <?= htmlspecialchars($v['email'] ?? '') ?></p>
                    <p class="mb-1 small">Idade: <?= htmlspecialchars($v['idade'] ?? '') ?></p>
                    <p class="mb-0 small text-muted">Tipo de carro: <?= htmlspecialchars($v['tipo_de_carro'] ?? '') ?></p>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="text-muted">Nenhum voluntário cadastrado.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <!-- PCD (direita) -->
      <div class="col-12 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header bg-success text-white">PCD</div>
          <div class="card-body">
            <?php if (!empty($pcds)): ?>
              <div class="list-group">
                <?php foreach ($pcds as $p): ?>
                  <div class="list-group-item">
                    <h5 class="mb-1"><?= htmlspecialchars($p['nome'] ?? '') ?></h5>
                    <p class="mb-1 small">E-mail: <?= htmlspecialchars($p['email'] ?? '') ?></p>
                    <p class="mb-1 small">Idade: <?= htmlspecialchars($p['idade'] ?? '') ?></p>
                    <p class="mb-0 small text-muted">Deficiência: <?= htmlspecialchars($p['pcd'] ?? $p['tipo_de_pcd'] ?? '') ?></p>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="text-muted">Nenhuma pessoa PCD cadastrada.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Bootstrap JS (opcional) e script pequeno para comportamento de UI -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>