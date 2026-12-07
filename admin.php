<?php
require_once __DIR__ . '/../api/conexao.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['sair'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$msg = '';
$tipoMsg = 'success';

function processarUploadImagem(array $file): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    $extPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $extPermitidas, true)) return null;

    $dirDestino = __DIR__ . '/imagens/';
    if (!is_dir($dirDestino)) mkdir($dirDestino, 0775, true);

    $nomeArquivo = uniqid('prod_', true) . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $dirDestino . $nomeArquivo)) {
        return 'imagens/' . $nomeArquivo;
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar' || $acao === 'editar') {
        $id         = (int) ($_POST['id'] ?? 0);
        $nome       = trim($_POST['nome'] ?? '');
        $categoria  = $_POST['categoria'] ?? 'doce';
        $descricao  = trim($_POST['descricao'] ?? '');
        $preco      = (float) str_replace(',', '.', $_POST['preco'] ?? 0);
        $unidade    = trim($_POST['unidade'] ?? 'unidade');
        $estoque    = max(0, (int) ($_POST['estoque'] ?? 0));
        $disponivel = isset($_POST['disponivel']) ? 1 : 0;
        $imagemUrl  = trim($_POST['imagem_url'] ?? '');

        if (!empty($_FILES['imagem_arquivo']['name'])) {
            $upload = processarUploadImagem($_FILES['imagem_arquivo']);
            if ($upload) $imagemUrl = $upload;
        }

        if ($nome === '' || $preco <= 0 || !in_array($categoria, ['doce', 'salgado', 'kit'], true)) {
            $msg = 'Preencha todos os campos obrigatórios e informe um preço maior que zero.';
            $tipoMsg = 'danger';
        } elseif ($acao === 'cadastrar') {
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria, descricao, preco, unidade, imagem_url, disponivel, estoque) VALUES (:nome, :cat, :desc, :preco, :unid, :img, :disp, :est)");
            $stmt->execute([
                ':nome'  => $nome,
                ':cat'   => $categoria,
                ':desc'  => $descricao,
                ':preco' => $preco,
                ':unid'  => $unidade ?: 'unidade',
                ':img'   => $imagemUrl ?: 'imagens/brigadeiro.jpg',
                ':disp'  => $disponivel,
                ':est'   => $estoque
            ]);
            $msg = 'Produto cadastrado com sucesso!';
        } elseif ($acao === 'editar' && $id > 0) {
            $stmt = $pdo->prepare("UPDATE produtos SET nome = :nome, categoria = :cat, descricao = :desc, preco = :preco, unidade = :unid, imagem_url = :img, disponivel = :disp, estoque = :est WHERE id = :id");
            $stmt->execute([
                ':nome'  => $nome,
                ':cat'   => $categoria,
                ':desc'  => $descricao,
                ':preco' => $preco,
                ':unid'  => $unidade ?: 'unidade',
                ':img'   => $imagemUrl,
                ':disp'  => $disponivel,
                ':est'   => $estoque,
                ':id'    => $id
            ]);
            $msg = 'Produto atualizado com sucesso!';
        }
    }

    if ($acao === 'toggle_status') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE produtos SET disponivel = NOT disponivel WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $msg = 'Disponibilidade alterada!';
    }

    if ($acao === 'excluir') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $msg = 'Produto removido do catálogo.';
        $tipoMsg = 'warning';
    }
}

$filtroStatus = $_GET['status'] ?? 'todos';
$sqlProdutos = "SELECT * FROM produtos";
if ($filtroStatus === 'disponiveis') {
    $sqlProdutos .= " WHERE disponivel = 1 AND estoque > 0";
} elseif ($filtroStatus === 'esgotados') {
    $sqlProdutos .= " WHERE disponivel = 0 OR estoque = 0";
}
$sqlProdutos .= " ORDER BY id DESC";
$produtos = $pdo->query($sqlProdutos)->fetchAll();

$pedidos = $pdo->query("SELECT * FROM pedidos ORDER BY criado_em DESC LIMIT 30")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Painel Administrativo | Sabores da Marta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header class="sticky-top shadow-sm py-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="brand-badge"><i class="bi bi-sliders"></i></span>
        <div>
          <span class="brand-title d-block lh-1">Painel da Marta</span>
          <small class="brand-subtitle">Gerenciamento de Vitrine & Pedidos</small>
        </div>
      </div>

      <div class="d-flex gap-2">
        <a href="index.php" class="btn btn-outline-custom btn-sm">
          <i class="bi bi-shop me-1"></i>Ver Vitrine
        </a>
        <a href="admin.php?sair=1" class="btn btn-outline-danger btn-sm">
          <i class="bi bi-box-arrow-right me-1"></i>Sair
        </a>
      </div>
    </div>
  </header>

  <main class="container py-4">
    <?php if ($msg): ?>
      <div class="alert alert-<?= $tipoMsg ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <ul class="nav nav-pills mb-4 gap-2" id="adminTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="filter-btn active" data-bs-toggle="tab" data-bs-target="#tabProdutos" type="button">
          <i class="bi bi-cake2 me-1"></i>Produtos (<?= count($produtos) ?>)
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="filter-btn" data-bs-toggle="tab" data-bs-target="#tabPedidos" type="button">
          <i class="bi bi-receipt me-1"></i>Histórico de Encomendas (<?= count($pedidos) ?>)
        </button>
      </li>
    </ul>

    <div class="tab-content">
      <!-- ABA 1: CRUD DE PRODUTOS -->
      <div class="tab-pane fade show active" id="tabProdutos">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div class="btn-group btn-group-sm">
            <a href="admin.php?status=todos" class="btn <?= $filtroStatus === 'todos' ? 'btn-primary-custom' : 'btn-outline-custom' ?>">Todos</a>
            <a href="admin.php?status=disponiveis" class="btn <?= $filtroStatus === 'disponiveis' ? 'btn-primary-custom' : 'btn-outline-custom' ?>">Disponíveis</a>
            <a href="admin.php?status=esgotados" class="btn <?= $filtroStatus === 'esgotados' ? 'btn-primary-custom' : 'btn-outline-custom' ?>">Indisponíveis / Esgotados</a>
          </div>

          <button class="btn btn-primary-custom btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalProduto" onclick="abrirModalNovo()">
            <i class="bi bi-plus-lg me-1"></i>Novo Produto
          </button>
        </div>

        <div class="table-responsive rounded-4 border border-subtle shadow-sm">
          <table class="table align-middle mb-0">
            <thead class="section-alt">
              <tr>
                <th>Foto</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço / Unidade</th>
                <th>Estoque</th>
                <th>Status</th>
                <th class="text-end">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($produtos as $p): ?>
                <tr>
                  <td>
                    <img src="<?= htmlspecialchars($p['imagem_url']) ?>" alt="" width="54" height="54" class="rounded-3 object-fit-cover" />
                  </td>
                  <td>
                    <strong class="d-block"><?= htmlspecialchars($p['nome']) ?></strong>
                    <small class="text-muted-custom"><?= htmlspecialchars($p['descricao']) ?></small>
                  </td>
                  <td><span class="badge bg-secondary text-capitalize"><?= htmlspecialchars($p['categoria']) ?></span></td>
                  <td>
                    <strong class="text-accent">R$ <?= number_format($p['preco'], 2, ',', '.') ?></strong>
                    <small class="d-block text-muted-custom"><?= htmlspecialchars($p['unidade']) ?></small>
                  </td>
                  <td><span class="fw-semibold"><?= (int)$p['estoque'] ?> un.</span></td>
                  <td>
                    <form method="POST" class="d-inline">
                      <input type="hidden" name="acao" value="toggle_status" />
                      <input type="hidden" name="id" value="<?= $p['id'] ?>" />
                      <button type="submit" class="btn btn-sm <?= ($p['disponivel'] && $p['estoque'] > 0) ? 'btn-success' : 'btn-secondary' ?>">
                        <?= ($p['disponivel'] && $p['estoque'] > 0) ? 'Disponível' : 'Indisponível' ?>
                      </button>
                    </form>
                  </td>
                  <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick='abrirModalEditar(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-pencil"></i>
                    </button>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                      <input type="hidden" name="acao" value="excluir" />
                      <input type="hidden" name="id" value="<?= $p['id'] ?>" />
                      <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ABA 2: ENCOMENDAS REGISTRADAS -->
      <div class="tab-pane fade" id="tabPedidos">
        <div class="table-responsive rounded-4 border border-subtle shadow-sm">
          <table class="table align-middle mb-0">
            <thead class="section-alt">
              <tr>
                <th>#</th>
                <th>Data / Hora</th>
                <th>Cliente</th>
                <th>Itens do Pedido</th>
                <th>Observações</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($pedidos)): ?>
                <tr><td colspan="6" class="text-center py-4 text-muted-custom">Nenhuma pré-encomenda registrada ainda.</td></tr>
              <?php else: ?>
                <?php foreach ($pedidos as $ped): ?>
                  <tr>
                    <td><strong>#<?= $ped['id'] ?></strong></td>
                    <td class="small"><?= date('d/m/Y H:i', strtotime($ped['criado_em'])) ?></td>
                    <td><?= htmlspecialchars($ped['cliente_nome'] ?: 'Não informado') ?></td>
                    <td class="small"><?= nl2br(htmlspecialchars($ped['itens'])) ?></td>
                    <td class="small text-muted-custom"><?= htmlspecialchars($ped['observacoes'] ?: '-') ?></td>
                    <td><strong class="text-accent">R$ <?= number_format($ped['valor_total'], 2, ',', '.') ?></strong></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <!-- MODAL CADASTRAR / EDITAR PRODUTO -->
  <div class="modal fade" id="modalProduto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" enctype="multipart/form-data" class="modal-content" style="background-color: var(--bg-card);">
        <div class="modal-header border-subtle">
          <h5 class="modal-title fw-bold" id="modalTitulo">Novo Produto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="acao" id="formAcao" value="cadastrar" />
          <input type="hidden" name="id" id="formId" value="" />

          <div class="mb-3">
            <label class="form-label small fw-semibold">Nome do Produto *</label>
            <input type="text" name="nome" id="formNome" class="form-control" required />
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-semibold">Categoria *</label>
              <select name="categoria" id="formCategoria" class="form-select">
                <option value="doce">Doce</option>
                <option value="salgado">Salgado</option>
                <option value="kit">Kit Festa</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Preço (R$) *</label>
              <input type="number" step="0.01" min="0.01" name="preco" id="formPreco" class="form-control" required />
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-7">
              <label class="form-label small fw-semibold">Unidade / Medida</label>
              <input type="text" name="unidade" id="formUnidade" class="form-control" placeholder="Ex: 100 unidades, Fatia" value="unidade" />
            </div>
            <div class="col-5">
              <label class="form-label small fw-semibold">Estoque Diário</label>
              <input type="number" min="0" name="estoque" id="formEstoque" class="form-control" value="20" />
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Descrição</label>
            <textarea name="descricao" id="formDescricao" class="form-control" rows="2"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Enviar Foto (.jpg / .png)</label>
            <input type="file" name="imagem_arquivo" class="form-control form-control-sm mb-2" accept="image/*" />
            <input type="text" name="imagem_url" id="formImagemUrl" class="form-control form-control-sm" placeholder="Ou caminho/URL: imagens/brigadeiro.jpg" />
          </div>

          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="disponivel" id="formDisponivel" checked />
            <label class="form-check-label small fw-semibold" for="formDisponivel">Produto ativo na vitrine</label>
          </div>
        </div>
        <div class="modal-footer border-subtle">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary-custom btn-sm px-4">Salvar Produto</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const modal = new bootstrap.Modal(document.getElementById('modalProduto'));

    function abrirModalNovo() {
      document.getElementById('modalTitulo').textContent = 'Cadastrar Novo Produto';
      document.getElementById('formAcao').value = 'cadastrar';
      document.getElementById('formId').value = '';
      document.getElementById('formNome').value = '';
      document.getElementById('formCategoria').value = 'doce';
      document.getElementById('formPreco').value = '';
      document.getElementById('formUnidade').value = '100 unidades';
      document.getElementById('formEstoque').value = '20';
      document.getElementById('formDescricao').value = '';
      document.getElementById('formImagemUrl').value = 'imagens/brigadeiro.jpg';
      document.getElementById('formDisponivel').checked = true;
    }

    function abrirModalEditar(p) {
      document.getElementById('modalTitulo').textContent = 'Editar Produto';
      document.getElementById('formAcao').value = 'editar';
      document.getElementById('formId').value = p.id;
      document.getElementById('formNome').value = p.nome;
      document.getElementById('formCategoria').value = p.categoria;
      document.getElementById('formPreco').value = p.preco;
      document.getElementById('formUnidade').value = p.unidade;
      document.getElementById('formEstoque').value = p.estoque;
      document.getElementById('formDescricao').value = p.descricao || '';
      document.getElementById('formImagemUrl').value = p.imagem_url || '';
      document.getElementById('formDisponivel').checked = Number(p.disponivel) === 1;
      modal.show();
    }
  </script>
</body>
</html>