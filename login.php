<?php
require_once __DIR__ . '/../api/conexao.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

// Garante que o usuário padrão exista com o hash exato do PHP atual
$check = $pdo->prepare("SELECT id FROM usuarios WHERE email = 'marta@sabores.com' LIMIT 1");
$check->execute();
if (!$check->fetch()) {
    $hashPadrao = password_hash('123456', PASSWORD_DEFAULT);
    $ins = $pdo->prepare("INSERT INTO usuarios (email, senha) VALUES ('marta@sabores.com', :senha)");
    $ins->execute([':senha' => $hashPadrao]);
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = 'Preencha e-mail e senha.';
    } else {
        $stmt = $pdo->prepare("SELECT id, email, senha FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_email'] = $user['email'];
            header('Location: admin.php');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Administrativo | Sabores da Marta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 section-alt">

  <div class="card border-0 shadow-lg rounded-4 p-4" style="max-width: 400px; width: 100%; background-color: var(--bg-card);">
    <div class="text-center mb-4">
      <span class="brand-badge mb-2"><i class="bi bi-lock-fill"></i></span>
      <h1 class="h4 fw-bold mb-1">Área da Dona Marta</h1>
      <small class="text-muted-custom">Acesse para gerenciar produtos e encomendas</small>
    </div>

    <?php if ($erro): ?>
      <div class="alert alert-danger py-2 small text-center"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="marta@sabores.com" required />
      </div>

      <div class="mb-4">
        <label for="senha" class="form-label small fw-semibold">Senha</label>
        <input type="password" id="senha" name="senha" class="form-control" placeholder="123456" required />
      </div>

      <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3">
        <i class="bi bi-box-arrow-in-right me-1"></i>Entrar no Painel
      </button>

      <div class="text-center">
        <a href="index.php" class="small text-decoration-none text-accent">
          <i class="bi bi-arrow-left me-1"></i>Voltar para a Vitrine
        </a>
      </div>
    </form>
  </div>

</body>
</html>