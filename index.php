<?php
require_once __DIR__ . '/../api/conexao.php';

// Busca apenas produtos ativos e com estoque disponível no banco
$stmt = $pdo->query("SELECT * FROM produtos WHERE disponivel = 1 AND estoque > 0 ORDER BY id ASC");
$produtos = $stmt->fetchAll();

$mapaCategorias = [
    'doce'    => ['filtro' => 'doces',    'tag' => 'Doces'],
    'salgado' => ['filtro' => 'salgados', 'tag' => 'Salgados'],
    'kit'     => ['filtro' => 'kits',     'tag' => 'Kits Festa'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sabores da Marta | Doces & Salgados Artesanais</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- ================= HEADER / NAVEGAÇÃO ================= -->
  <header class="sticky-top shadow-sm">
    <nav class="navbar navbar-expand-lg py-3">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#inicio">
          <span class="brand-badge"><i class="bi bi-cake2-fill"></i></span>
          <div>
            <span class="brand-title d-block lh-1">Sabores da Marta</span>
            <small class="brand-subtitle">Doces & Salgados Artesanais</small>
          </div>
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-3">
          <a href="login.php" class="btn btn-icon" title="Área Administrativa" aria-label="Área Administrativa">
            <i class="bi bi-person-lock"></i>
          </a>

          <button id="themeToggle" class="btn btn-icon" aria-label="Alternar tema" title="Alternar Tema">
            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
          </button>

          <button class="btn btn-cart position-relative" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
            <i class="bi bi-bag-heart-fill me-1"></i>
            <span class="d-none d-sm-inline">Pedido</span>
            <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
          </button>

          <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list fs-2"></i>
          </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2 justify-content-center" id="navbarNav">
          <ul class="navbar-nav gap-lg-3 mt-3 mt-lg-0">
            <li class="nav-item"><a class="nav-link" href="#inicio">Início</a></li>
            <li class="nav-item"><a class="nav-link" href="#cardapio" data-filter-link="doces">Doces</a></li>
            <li class="nav-item"><a class="nav-link" href="#cardapio" data-filter-link="salgados">Salgados</a></li>
            <li class="nav-item"><a class="nav-link" href="#cardapio" data-filter-link="kits">Kits Festa</a></li>
            <li class="nav-item"><a class="nav-link" href="#contato">Contato</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main>
    <!-- ================= HERO SECTION ================= -->
    <section id="inicio" class="hero-section py-5">
      <div class="container py-lg-4">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <span class="badge-pill-custom mb-3 d-inline-block">
              <i class="bi bi-stars me-1"></i> Feito sob encomenda com afeto
            </span>
            <h1 class="display-4 fw-bold mb-3 hero-title">
              O sabor caseiro que transforma a sua festa.
            </h1>
            <p class="lead mb-4 hero-text">
              Salgados sequinhos e crocantes, doces gourmet enrolados à mão e kits completos para aniversários, reuniões ou aquele lanche especial da tarde.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <a href="#cardapio" class="btn btn-primary-custom btn-lg px-4">
                <i class="bi bi-book-half me-2"></i>Ver Cardápio
              </a>
              <button type="button" class="btn btn-outline-custom btn-lg px-4" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
                <i class="bi bi-whatsapp me-2"></i>Fazer Encomenda
              </button>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-image-wrapper">
              <img src="imagens/herooo.png" alt="Mesa de doces e salgados Sabores da Marta" class="img-fluid rounded-4 shadow-lg hero-img" />
              <div class="floating-card shadow">
                <div class="d-flex align-items-center gap-3">
                  <div class="floating-icon"><i class="bi bi-award-fill"></i></div>
                  <div>
                    <strong class="d-block">Receita de Família</strong>
                    <small class="text-muted-custom">Ingredientes selecionados</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= CALCULADORA DE FESTA ================= -->
    <section id="calculadora" class="py-3 section-alt border-top border-bottom border-subtle">
      <div class="container">
        <div class="calc-bar d-flex flex-wrap align-items-center justify-content-between gap-3 py-1">
          <div class="d-flex align-items-center gap-2">
            <span class="calc-mini-icon"><i class="bi bi-calculator-fill"></i></span>
            <div>
              <strong class="d-block lh-1 small text-uppercase text-accent">Calculadora de Festa</strong>
              <small class="text-muted-custom">Média de 10 salgados e 5 doces por pessoa</small>
            </div>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
            <div class="input-group input-group-sm" style="width: 175px;">
              <span class="input-group-text">Convidados</span>
              <input type="number" id="guestCount" class="form-control fw-bold text-center" min="5" max="500" value="20" />
            </div>

            <div class="calc-pill px-3 py-1 rounded-pill small">
              <span class="text-muted-custom">Salgados:</span>
              <strong class="text-accent" id="calcSalgados">200 un.</strong>
              <small class="text-muted-custom" id="calcCentosSalgados">(2 centos)</small>
            </div>

            <div class="calc-pill px-3 py-1 rounded-pill small">
              <span class="text-muted-custom">Doces:</span>
              <strong class="text-accent" id="calcDoces">100 un.</strong>
              <small class="text-muted-custom" id="calcCentosDoces">(1 cento)</small>
            </div>

            <button type="button" id="addSuggestedBtn" class="btn btn-primary-custom btn-sm px-3">
              <i class="bi bi-plus-circle me-1"></i>Adicionar Sugestão
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= CATÁLOGO DINÂMICO DO BANCO DE DADOS ================= -->
    <section id="cardapio" class="py-5">
      <div class="container">
        <div class="text-center mx-auto mb-4" style="max-width: 620px;">
          <span class="text-uppercase fw-bold small text-accent">Cardápio Digital</span>
          <h2 class="display-6 fw-bold mt-1">Escolha suas delícias</h2>
          <p class="text-muted-custom">Itens atualizados em tempo real pela cozinha da Dona Marta.</p>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
          <button type="button" class="btn filter-btn active" data-category="todos">Todos os Itens</button>
          <button type="button" class="btn filter-btn" data-category="doces">Doces Artesanais</button>
          <button type="button" class="btn filter-btn" data-category="salgados">Salgados</button>
          <button type="button" class="btn filter-btn" data-category="kits">Kits Festa</button>
        </div>

        <div class="row g-4" id="productGrid">
          <?php if (empty($produtos)): ?>
            <div class="col-12 text-center py-5 text-muted-custom">
              <p class="fs-5">Nenhum item disponível no momento. Volte em breve!</p>
            </div>
          <?php else: ?>
            <?php foreach ($produtos as $p):
              $catInfo = $mapaCategorias[$p['categoria']] ?? ['filtro' => 'doces', 'tag' => 'Especial'];
            ?>
              <div class="col-12 col-sm-6 col-lg-3 product-item" data-category="<?= $catInfo['filtro'] ?>">
                <article class="product-card">
                  <div class="product-img-container">
                    <img src="<?= htmlspecialchars($p['imagem_url'] ?: 'imagens/brigadeiro.jpg') ?>" alt="<?= htmlspecialchars($p['nome']) ?>" loading="lazy" />
                    <span class="category-tag"><?= $catInfo['tag'] ?></span>
                  </div>
                  <div class="product-body">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <small class="text-muted-custom fw-semibold"><?= htmlspecialchars($p['unidade']) ?></small>
                      <small class="text-muted-custom">Restam <?= (int)$p['estoque'] ?></small>
                    </div>
                    <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($p['nome']) ?></h3>
                    <p class="small text-muted-custom mb-3 flex-grow-1"><?= htmlspecialchars($p['descricao']) ?></p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-subtle">
                      <span class="product-price">R$ <?= number_format($p['preco'], 2, ',', '.') ?></span>
                      <button
                        type="button"
                        class="btn btn-primary-custom btn-sm px-3"
                        onclick='addToCart(<?= (int)$p["id"] ?>, <?= json_encode($p["nome"], JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= (float)$p["preco"] ?>)'
                      >
                        <i class="bi bi-plus-lg me-1"></i>Adicionar
                      </button>
                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer id="contato" class="footer-section pt-5 pb-4">
    <div class="container">
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-muted-custom">
        <p class="mb-2 mb-sm-0">&copy; 2026 Sabores da Marta - Doces & Salgados Artesanais.</p>
        <a href="login.php" class="text-decoration-none text-accent fw-semibold">
          <i class="bi bi-gear-fill me-1"></i>Painel Administrativo
        </a>
      </div>
    </div>
  </footer>

  <!-- Botão Flutuante WhatsApp -->
  <a href="https://wa.me/5511999999999?text=Ol%C3%A1%20Dona%20Marta!%20Vim%20pelo%20site." target="_blank" rel="noopener noreferrer" class="whatsapp-float shadow-lg">
    <i class="bi bi-whatsapp"></i>
  </a>

  <!-- Offcanvas Carrinho -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas">
    <div class="offcanvas-header border-bottom border-subtle">
      <h5 class="offcanvas-title fw-bold"><i class="bi bi-bag-heart-fill text-accent me-2"></i>Sua Pré-Encomenda</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <div id="cartItemsContainer" class="flex-grow-1 overflow-auto pe-1"></div>
      <div class="border-top border-subtle pt-3 mt-3">
        <div class="mb-2">
          <label for="customerName" class="form-label small fw-semibold">Seu Nome</label>
          <input type="text" id="customerName" class="form-control form-control-sm" placeholder="Ex: Ana Paula" />
        </div>
        <div class="mb-3">
          <label for="orderNotes" class="form-label small fw-semibold">Data da festa / Observações</label>
          <input type="text" id="orderNotes" class="form-control form-control-sm" placeholder="Ex: Sábado às 15h" />
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="fw-semibold">Total Estimado:</span>
          <strong class="fs-4 text-accent" id="cartTotal">R$ 0,00</strong>
        </div>
        <button type="button" id="sendWhatsappBtn" class="btn btn-success w-100 btn-lg fw-semibold" disabled>
          <i class="bi bi-whatsapp me-2"></i>Finalizar no WhatsApp
        </button>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div class="toast-container position-fixed bottom-0 start-0 p-3">
    <div id="addedToast" class="toast align-items-center border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body fw-medium" id="toastMessage">Item adicionado!</div>
        <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>