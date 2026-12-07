const WHATSAPP_NUMBER = "5511999999999";
let cart = [];

const filterButtons = document.querySelectorAll(".filter-btn");
const productItems = document.querySelectorAll(".product-item");
const cartBadge = document.getElementById("cartBadge");
const cartItemsContainer = document.getElementById("cartItemsContainer");
const cartTotalEl = document.getElementById("cartTotal");
const sendWhatsappBtn = document.getElementById("sendWhatsappBtn");
const toastEl = document.getElementById("addedToast");
const toastMessageEl = document.getElementById("toastMessage");

function formatBRL(value) {
  return value.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

filterButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    filterButtons.forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    const category = btn.dataset.category;
    productItems.forEach((item) => {
      item.style.display = (category === "todos" || item.dataset.category === category) ? "block" : "none";
    });
  });
});

document.querySelectorAll("[data-filter-link]").forEach((link) => {
  link.addEventListener("click", () => {
    const targetBtn = document.querySelector(`.filter-btn[data-category="${link.dataset.filterLink}"]`);
    if (targetBtn) targetBtn.click();
  });
});

function addToCart(id, name, price, qty = 1) {
  const existing = cart.find((item) => item.id === id);
  if (existing) {
    existing.quantity += qty;
  } else {
    cart.push({ id, name, price, quantity: qty });
  }
  updateCartUI();

  if (toastEl && typeof bootstrap !== "undefined") {
    toastMessageEl.textContent = `"${name}" adicionado ao pedido!`;
    bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2000 }).show();
  }
}

function changeQuantity(id, delta) {
  const idx = cart.findIndex((item) => item.id === id);
  if (idx === -1) return;
  cart[idx].quantity += delta;
  if (cart[idx].quantity <= 0) cart.splice(idx, 1);
  updateCartUI();
}

function updateCartUI() {
  const totalItems = cart.reduce((acc, item) => acc + item.quantity, 0);
  const totalValue = cart.reduce((acc, item) => acc + item.price * item.quantity, 0);

  cartBadge.textContent = totalItems;
  cartTotalEl.textContent = formatBRL(totalValue);
  sendWhatsappBtn.disabled = cart.length === 0;

  if (cart.length === 0) {
    cartItemsContainer.innerHTML = `<div class="text-center py-5 text-muted-custom"><i class="bi bi-bag-x fs-1 d-block mb-2"></i><p class="mb-0">Sua sacola está vazia.</p></div>`;
    return;
  }

  cartItemsContainer.innerHTML = cart.map((item) => `
    <div class="cart-item-row mb-2 d-flex justify-content-between align-items-center gap-2">
      <div>
        <strong class="d-block small">${item.name}</strong>
        <small class="text-muted-custom">${formatBRL(item.price)} cada</small>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-0" onclick="changeQuantity(${item.id}, -1)">-</button>
        <span class="fw-bold small">${item.quantity}</span>
        <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-0" onclick="changeQuantity(${item.id}, 1)">+</button>
      </div>
    </div>
  `).join("");
}

sendWhatsappBtn.addEventListener("click", async () => {
  if (cart.length === 0) return;

  const cliente = document.getElementById("customerName").value.trim();
  const observacoes = document.getElementById("orderNotes").value.trim();
  const total = cart.reduce((acc, item) => acc + item.price * item.quantity, 0);

  try {
    await fetch("../api/salvar_pedido.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ cliente, observacoes, itens: cart, total })
    });
  } catch (e) {
    console.warn("Pedido enviado sem gravação local:", e);
  }

  let message = `Olá, Dona Marta! Gostaria de fazer uma pré-encomenda pelo site:\n\n`;
  if (cliente) message += `*Cliente:* ${cliente}\n\n`;
  message += `*Itens do Pedido:*\n`;
  cart.forEach((item) => {
    message += `• ${item.quantity}x ${item.name} (${formatBRL(item.price * item.quantity)})\n`;
  });
  message += `\n*Total Estimado:* ${formatBRL(total)}\n`;
  if (observacoes) message += `*Observações / Data:* ${observacoes}\n`;

  window.open(`https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`, "_blank", "noopener,noreferrer");
});

const guestCountInput = document.getElementById("guestCount");
function updatePartyCalculator() {
  const guests = Math.max(1, parseInt(guestCountInput.value, 10) || 0);
  const salgados = guests * 10;
  const doces = guests * 5;
  const centosSalgados = Math.ceil(salgados / 100);
  const centosDoces = Math.ceil(doces / 100);

  document.getElementById("calcSalgados").textContent = `${salgados} un.`;
  document.getElementById("calcDoces").textContent = `${doces} un.`;
  document.getElementById("calcCentosSalgados").textContent = `(${centosSalgados} ${centosSalgados === 1 ? "cento" : "centos"})`;
  document.getElementById("calcCentosDoces").textContent = `(${centosDoces} ${centosDoces === 1 ? "cento" : "centos"})`;
  return { centosSalgados, centosDoces };
}

guestCountInput.addEventListener("input", updatePartyCalculator);
document.getElementById("addSuggestedBtn").addEventListener("click", () => {
  const { centosSalgados, centosDoces } = updatePartyCalculator();
  addToCart(5, "Cento de Salgados Variados", 98.00, centosSalgados);
  addToCart(1, "Cento de Brigadeiro Gourmet", 135.00, centosDoces);
});

const themeToggleBtn = document.getElementById("themeToggle");
const themeIcon = document.getElementById("themeIcon");
function applyTheme(theme) {
  document.documentElement.setAttribute("data-theme", theme);
  localStorage.setItem("sabores_marta_theme", theme);
  themeIcon.className = theme === "dark" ? "bi bi-sun-fill" : "bi bi-moon-stars-fill";
}
applyTheme(localStorage.getItem("sabores_marta_theme") || "light");
themeToggleBtn.addEventListener("click", () => {
  applyTheme(document.documentElement.getAttribute("data-theme") === "light" ? "dark" : "light");
});

updateCartUI();
updatePartyCalculator();