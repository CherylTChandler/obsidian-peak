<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>OBSIDIAN PEAK | Alpine Edition · Summit Ready</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;500;600;700&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --bg: #040a08;
      --surface: #080f0c;
      --surface-elevated: #101a14;
      --text: #d6eee0;
      --text-soft: #6a9a78;
      --text-muted: #2a4a34;
      --accent: #0fb86a;
      --accent-glow: #1affa0;
      --accent-deep: #097a46;
      --accent-subtle: #051a0e;
      --gold: #a8e063;
      --border-light: #1a3024;
      --shadow-sm: 0 12px 28px rgba(0,0,0,0.85);
      --shadow-lg: 0 25px 50px -12px rgba(0,0,0,0.95);
      --glow-peak: 0 0 18px rgba(15,184,106,0.5);
      --transition: 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    [data-theme="light"] {
      --bg: #e8f5ed;
      --surface: #fff;
      --surface-elevated: #f0faf4;
      --text: #041a0c;
      --text-soft: #2a6a40;
      --text-muted: #a8ceb8;
      --accent: #0a9a56;
      --accent-glow: #0fb86a;
      --accent-deep: #077040;
      --accent-subtle: #e0f7ec;
      --gold: #4a9a20;
      --border-light: #b8d8c4;
      --shadow-sm: 0 12px 28px rgba(0,0,0,0.05);
      --shadow-lg: 0 25px 50px -12px rgba(0,0,0,0.1);
      --glow-peak: 0 0 12px rgba(15,184,106,0.2);
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Rajdhani', sans-serif;
      scroll-behavior: smooth;
      line-height: 1.4;
    }

    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: var(--surface-elevated); }
    ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 20px; }

    .ash-header {
      position: fixed; width: 100%; top: 0; z-index: 1000;
      background: rgba(4,10,8,0.94);
      backdrop-filter: blur(14px);
      border-bottom: 2px solid var(--accent);
      box-shadow: 0 4px 20px rgba(15,184,106,0.2);
      transition: var(--transition);
    }
    [data-theme="light"] .ash-header { background: rgba(232,245,237,0.96); }

    .nav-container {
      max-width: 1400px; margin: 0 auto; padding: 0.7rem 2rem;
      display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
    }

    .brand {
      font-family: 'Orbitron', sans-serif;
      font-size: 1.6rem; letter-spacing: 0.1em;
      background: linear-gradient(125deg, var(--gold) 20%, var(--accent) 80%);
      -webkit-background-clip: text; background-clip: text; color: transparent;
    }

    .nav-links {
      display: flex; gap: 2rem; font-size: 0.75rem;
      text-transform: uppercase; font-weight: 700; letter-spacing: 3px;
    }
    .nav-links a { color: var(--text); text-decoration: none; transition: 0.2s; }
    .nav-links a:hover { color: var(--gold); text-shadow: 0 0 8px var(--gold); }

    .utility-actions { display: flex; gap: 1.5rem; align-items: center; }
    #themeToggle { background: none; border: none; font-size: 1.25rem; cursor: pointer; color: var(--text); transition: 0.2s; }

    .cart-icon {
      position: relative; cursor: pointer; font-size: 1.35rem;
      display: flex; align-items: center; gap: 6px; transition: 0.2s;
    }
    .cart-icon:hover { color: var(--gold); }
    .cart-count {
      background: var(--accent); color: #000; font-size: 0.6rem; font-weight: 800;
      border-radius: 30px; width: 18px; height: 18px;
      display: inline-flex; align-items: center; justify-content: center;
      position: absolute; top: -8px; right: -12px;
    }

    .hero-ash {
      min-height: 90vh; display: flex; align-items: center; position: relative;
      background-image: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=2070&auto=format&fit=crop');
      background-size: cover; background-position: 50% 35%;
    }
    .hero-ash::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(100deg, rgba(4,10,8,0.92) 30%, rgba(0,0,0,0.45) 80%); z-index: 1;
    }
    .hero-ash::after {
      content: ''; position: absolute; inset: 0;
      background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(15,184,106,0.025) 2px, rgba(15,184,106,0.025) 4px);
      z-index: 2; pointer-events: none;
    }
    .hero-content { position: relative; z-index: 3; max-width: 680px; padding: 0 6%; }
    .hero-sub {
      font-size: 0.75rem; letter-spacing: 8px; text-transform: uppercase;
      font-weight: 700; margin-bottom: 1rem; color: var(--gold); opacity: 0.9;
    }
    .hero-main-title {
      font-family: 'Orbitron', sans-serif;
      font-size: clamp(3rem, 7vw, 5.5rem); line-height: 1.0;
      margin-bottom: 1.2rem; color: #fff; letter-spacing: 0.06em;
    }
    .hero-main-title span { color: var(--accent); }
    .hero-offer {
      font-size: 0.75rem; font-weight: 700; margin-bottom: 2rem;
      border-left: 3px solid var(--gold); padding: 0.6rem 1rem;
      background: rgba(0,0,0,0.5); backdrop-filter: blur(2px); display: inline-block;
      letter-spacing: 1px;
    }

    .btn-primary {
      background: var(--accent); color: #000; border: none;
      padding: 1rem 2.4rem; font-size: 0.75rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: 3px; cursor: pointer;
      transition: var(--transition); display: inline-block; text-decoration: none;
      clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 16px 100%, 0 calc(100% - 16px));
      font-family: 'Rajdhani', sans-serif;
    }
    .btn-primary:hover { background: var(--accent-glow); transform: translateX(6px); box-shadow: 0 0 22px var(--accent); }

    .collection-badge {
      max-width: 1400px; margin: 4rem auto 1rem auto; padding: 0 2rem;
      display: flex; justify-content: space-between; align-items: flex-end;
      flex-wrap: wrap; border-bottom: 2px solid var(--accent); padding-bottom: 1rem;
    }
    .collection-badge h2 {
      font-family: 'Orbitron', sans-serif; font-size: 1.8rem; letter-spacing: 0.08em;
      background: linear-gradient(125deg, var(--gold), var(--accent));
      -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .collection-badge p { color: var(--text-soft); font-size: 0.75rem; letter-spacing: 2px; }

    .grid-shop {
      max-width: 1400px; margin: 2rem auto 6rem auto; padding: 0 2rem;
      display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 2rem;
    }

    .product-card {
      background: var(--surface); transition: var(--transition);
      box-shadow: var(--shadow-sm); border: 1px solid var(--border-light);
      clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 20px 100%, 0 calc(100% - 20px));
      overflow: hidden;
    }
    .product-card:hover { transform: translateY(-5px); border-color: var(--accent); box-shadow: var(--glow-peak); }

    .card-img { position: relative; aspect-ratio: 1 / 1.25; overflow: hidden; background: #051a0e; }
    .card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.55s ease; filter: saturate(0.9) contrast(1.05); }
    .product-card:hover .card-img img { transform: scale(1.04); filter: saturate(1.1); }

    .quick-add-layer {
      position: absolute; bottom: 0; left: 0; right: 0;
      background: linear-gradient(to top, rgba(4,10,8,0.95), transparent);
      padding: 1rem; opacity: 0; transition: 0.25s; text-align: center;
    }
    .product-card:hover .quick-add-layer { opacity: 1; }

    .add-to-cart-btn {
      background: var(--accent); border: none; width: 85%; padding: 0.7rem;
      font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;
      cursor: pointer; color: #000;
      clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));
      transition: 0.2s; font-family: 'Rajdhani', sans-serif;
    }
    .add-to-cart-btn:hover { background: var(--accent-glow); box-shadow: 0 0 12px var(--accent); }

    .product-info { padding: 1rem; display: flex; justify-content: space-between; align-items: flex-start; }
    .product-details h4 { font-size: 0.6rem; font-weight: 700; text-transform: uppercase; color: var(--gold); letter-spacing: 3px; }
    .product-details h3 { font-family: 'Orbitron', sans-serif; font-size: 0.9rem; letter-spacing: 0.05em; margin-top: 4px; }
    .price-block { text-align: right; }
    .current-price { font-weight: 800; font-size: 1rem; color: var(--accent-glow); }
    .old-price { font-size: 0.7rem; text-decoration: line-through; color: var(--text-muted); margin-left: 0.3rem; }

    .cart-overlay { position: fixed; inset: 0; z-index: 2000; background: rgba(0,0,0,0.92); backdrop-filter: blur(10px); visibility: hidden; opacity: 0; transition: 0.3s ease; }
    .cart-overlay.active { visibility: visible; opacity: 1; }
    .cart-sidebar { position: fixed; top: 0; right: 0; width: 100%; max-width: 480px; height: 100vh; background: var(--surface); border-left: 2px solid var(--accent); transform: translateX(100%); transition: transform 0.35s cubic-bezier(0.2,0.9,0.4,1.1); display: flex; flex-direction: column; box-shadow: var(--shadow-lg); }
    .cart-overlay.active .cart-sidebar { transform: translateX(0); }
    .cart-header { padding: 1.5rem; border-bottom: 1px solid var(--accent); display: flex; justify-content: space-between; align-items: center; }
    .cart-header h3 { font-family: 'Orbitron', sans-serif; font-size: 1.4rem; letter-spacing: 0.08em; background: linear-gradient(135deg, var(--gold), var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .close-cart { background: none; border: none; font-size: 1.3rem; cursor: pointer; color: var(--text-muted); }
    .cart-items { flex: 1; overflow-y: auto; padding: 1.2rem; display: flex; flex-direction: column; gap: 1rem; }
    .cart-item { display: flex; gap: 1rem; padding: 0.7rem; background: var(--surface-elevated); border: 1px solid var(--border-light); clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px)); position: relative; }
    .cart-item-img { width: 70px; height: 85px; object-fit: cover; }
    .cart-item-details { flex: 1; }
    .cart-item-name { font-family: 'Orbitron', sans-serif; font-size: 0.75rem; letter-spacing: 0.05em; }
    .cart-item-price { font-size: 0.75rem; color: var(--accent-glow); font-weight: 700; }
    .cart-item-quantity { display: flex; align-items: center; gap: 10px; margin-top: 8px; }
    .quantity-btn { background: var(--accent-subtle); border: none; width: 26px; height: 26px; cursor: pointer; font-weight: bold; color: var(--accent); }
    .remove-item { position: absolute; top: 8px; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; }
    .cart-footer { padding: 1.5rem; border-top: 1px solid var(--accent); }
    .cart-total { display: flex; justify-content: space-between; font-weight: 800; font-size: 1.2rem; margin-bottom: 1rem; }
    .checkout-btn { width: 100%; background: var(--accent); color: #000; border: none; padding: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; cursor: pointer; clip-path: polygon(0 0, calc(100% - 14px) 0, 100% 14px, 100% 100%, 14px 100%, 0 calc(100% - 14px)); font-family: 'Rajdhani', sans-serif; font-size: 0.85rem; }
    .empty-cart { text-align: center; padding: 2rem; color: var(--text-muted); }
    footer { background: var(--surface-elevated); margin-top: 3rem; padding: 3rem 1.5rem; border-top: 2px solid var(--accent); text-align: center; }
    .footer-brand { font-family: 'Orbitron', sans-serif; font-size: 2rem; letter-spacing: 0.1em; background: linear-gradient(125deg, var(--gold), var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .footer-motto { font-size: 0.65rem; letter-spacing: 5px; margin-top: 0.8rem; color: var(--text-muted); }

    .modal-overlay { position: fixed; inset: 0; z-index: 2100; background: rgba(0,0,0,0.97); backdrop-filter: blur(12px); display: flex; align-items: center; justify-content: center; transition: opacity 0.2s ease; }
    .relic-modal { background: var(--surface); border: 1px solid var(--accent); max-width: 480px; width: 90%; padding: 2.5rem 2rem; text-align: center; clip-path: polygon(0 0, calc(100% - 24px) 0, 100% 24px, 100% 100%, 24px 100%, 0 calc(100% - 24px)); box-shadow: 0 0 40px rgba(15,184,106,0.35); }
    .modal-icon { font-size: 2.8rem; margin-bottom: 1rem; color: var(--gold); }
    .relic-modal h2 { font-family: 'Orbitron', sans-serif; font-size: 2rem; letter-spacing: 0.1em; background: linear-gradient(125deg, var(--gold), var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .btn-modal-secondary { background: transparent; border: 1px solid var(--gold); padding: 0.8rem 1.8rem; font-weight: 700; cursor: pointer; color: var(--text); margin-left: 0.5rem; clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px)); font-family: 'Rajdhani', sans-serif; }
    .modal-fade-out { opacity: 0; pointer-events: none; transition: opacity 0.2s; }
    @media (max-width: 700px) { .nav-container { padding: 0.8rem 1rem; } .grid-shop { padding: 0 1rem; gap: 1.2rem; } }
  </style>
</head>
<body>

<div id="entryModal" class="modal-overlay">
  <div class="relic-modal">
    <div class="modal-icon"><i class="fa-solid fa-mountain"></i></div>
    <h2>OBSIDIAN PEAK</h2>
    <p style="color: var(--text-soft); margin: 1rem 0 1.5rem; font-size: 0.9rem; letter-spacing: 1px;">ALPINE GRADE · SUMMIT READY · NO LIMITS</p>
    <div style="display: flex; gap: 0.8rem; justify-content: center;">
      <button id="enterBtn" class="btn-primary" style="padding: 0.7rem 2rem;">ASCEND NOW</button>
      <button id="laterBtn" class="btn-modal-secondary">BASE CAMP</button>
    </div>
    <button id="closeModalBtn" style="position: absolute; top: 18px; right: 20px; background: none; border: none; color: var(--text-muted); font-size: 1.3rem; cursor: pointer;">✕</button>
  </div>
</div>

<header class="ash-header">
  <div class="nav-container">
    <div class="brand">OBSIDIAN PEAK</div>
    <nav class="nav-links">
      <a href="#shop">ALPINE</a>
      <a href="#shop">SUMMIT GEAR</a>
      <a href="#shop">THERMAL</a>
      <a href="#">EXPEDITIONS</a>
    </nav>
    <div class="utility-actions">
      <button id="themeToggle">🌙</button>
      <div class="cart-icon" id="cartIcon">
        <i class="fas fa-mountain"></i>
        <span class="cart-count" id="cartCount">0</span>
      </div>
    </div>
  </div>
</header>

<main>
  <section class="hero-ash">
    <div class="hero-content">
      <div class="hero-sub">SS27 · SUMMIT EDITION</div>
      <h1 class="hero-main-title">OBSIDIAN<br /><span>PEAK</span></h1>
      <div class="hero-offer"><strong>SUMMIT LAUNCH:</strong> 30% OFF + FREE NECK GAITER</div>
      <a href="#shop" class="btn-primary">BEGIN THE ASCENT →</a>
    </div>
  </section>

  <div class="collection-badge" id="shop">
    <h2>◈ ALTITUDE PROTOCOL VOL.1</h2>
    <p>14 SUMMIT-GRADE PIECES · ENGINEERED FOR THE EXTREME</p>
  </div>

  <div class="grid-shop" id="productGrid"></div>
</main>

<footer>
  <div class="footer-brand">OBSIDIAN PEAK</div>
  <div class="footer-motto">CLIMB · ENDURE · CONQUER</div>
  <p style="font-size:0.6rem; margin-top: 1.5rem; opacity:0.5;">© 2026 Obsidian Peak — Engineered for those who go further.</p>
  <div style="margin-top: 1.5rem; display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap;">
    <a href="#" onclick="openLegal('privacy'); return false;" style="font-size:0.6rem; opacity:0.6; color:var(--text-soft); text-decoration:none; letter-spacing:1px; text-transform:uppercase;">Privacy Policy</a>
    <a href="#" onclick="openLegal('terms'); return false;" style="font-size:0.6rem; opacity:0.6; color:var(--text-soft); text-decoration:none; letter-spacing:1px; text-transform:uppercase;">Terms of Service</a>
    <a href="#" onclick="openLegal('returns'); return false;" style="font-size:0.6rem; opacity:0.6; color:var(--text-soft); text-decoration:none; letter-spacing:1px; text-transform:uppercase;">Return Policy</a>
  </div>
</footer>

<div id="cartOverlay" class="cart-overlay">
  <div class="cart-sidebar">
    <div class="cart-header">
      <h3>PEAK CART</h3>
      <button class="close-cart" id="closeCartBtn"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-items" id="cartItemsContainer">
      <div class="empty-cart">🏔️ Pack empty. Gear up for the summit.</div>
    </div>
    <div class="cart-footer" id="cartFooter" style="display: none;">
      <div class="cart-total"><span>TOTAL LOAD</span><span id="cartTotalPrice">$0.00</span></div>
      <button class="checkout-btn" id="checkoutBtn">SECURE THE SUMMIT →</button>
    </div>
  </div>
</div>

<script>
const products = [
  { id: 1, name: "Titanium Field Watch", category: "WATCHES", original: 129.99, discountPrice: 89.99, img: "https://images.pexels.com/photos/364822/pexels-photo-364822.jpeg", alt: "field watch" },

  { id: 2, name: "Trail Cargo Pants", category: "BOTTOMS", original: 109.99, discountPrice: 76.99, img: "https://images.pexels.com/photos/6311602/pexels-photo-6311602.jpeg", alt: "cargo pants" },

  { id: 3, name: "Summit Fleece Pullover", category: "LAYER", original: 92.99, discountPrice: 64.99, img: "https://images.pexels.com/photos/6311606/pexels-photo-6311606.jpeg", alt: "fleece pullover" },

  { id: 4, name: "Modular Chest Rig", category: "TACTICAL", original: 138.99, discountPrice: 97.99, img: "https://images.pexels.com/photos/6311582/pexels-photo-6311582.jpeg", alt: "chest rig" },

  { id: 5, name: "Merino Base Layer Top", category: "BASELAYER", original: 84.99, discountPrice: 59.99, img: "https://images.pexels.com/photos/6311607/pexels-photo-6311607.jpeg", alt: "merino top" },

  { id: 6, name: "3-Layer Shell Jacket", category: "OUTER", original: 249.99, discountPrice: 174.99, img: "https://images.pexels.com/photos/6311590/pexels-photo-6311590.jpeg", alt: "shell jacket" },

  { id: 7, name: "Quick-Dry Shorts", category: "BOTTOMS", original: 69.99, discountPrice: 48.99, img: "https://images.pexels.com/photos/6311586/pexels-photo-6311586.jpeg", alt: "dry shorts" },

  { id: 8, name: "Insulated Down Puffer", category: "OUTER", original: 219.99, discountPrice: 153.99, img: "https://images.pexels.com/photos/6311593/pexels-photo-6311593.jpeg", alt: "down puffer" },

  { id: 9, name: "DWR Treated T-Shirt", category: "TOPS", original: 54.99, discountPrice: 38.99, img: "https://images.pexels.com/photos/6311608/pexels-photo-6311608.jpeg", alt: "dwr shirt" },

  { id: 10, name: "Compression Baselayer Set", category: "BASELAYER", original: 74.99, discountPrice: 52.99, img: "https://images.pexels.com/photos/6311589/pexels-photo-6311589.jpeg", alt: "compression set" },

  { id: 11, name: "Trail Running Shoes", category: "FOOTWEAR", original: 134.99, discountPrice: 94.99, img: "https://images.pexels.com/photos/2529157/pexels-photo-2529157.jpeg", alt: "trail shoes" },

  { id: 12, name: "Waterproof Summit Cap", category: "HEADWEAR", original: 44.99, discountPrice: 31.99, img: "https://images.pexels.com/photos/6311388/pexels-photo-6311388.jpeg", alt: "summit cap" },

  { id: 13, name: "Windproof Trekking Gloves", category: "GLOVES", original: 67.99, discountPrice: 47.99, img: "https://images.pexels.com/photos/6311602/pexels-photo-6311602.jpeg", alt: "trekking gloves" },

  { id: 14, name: "40L Alpine Rucksack", category: "GEAR", original: 164.99, discountPrice: 114.99, img: "https://images.pexels.com/photos/1545743/pexels-photo-1545743.jpeg", alt: "alpine rucksack" }
];

  let cart = [];
  const cartOverlay = document.getElementById('cartOverlay');
  const cartIcon = document.getElementById('cartIcon');
  const closeCartBtn = document.getElementById('closeCartBtn');
  const cartItemsContainer = document.getElementById('cartItemsContainer');
  const cartFooter = document.getElementById('cartFooter');
  const cartTotalSpan = document.getElementById('cartTotalPrice');
  const cartCountSpan = document.getElementById('cartCount');

  function saveCart() { localStorage.setItem('obsidianpeak_cart', JSON.stringify(cart)); }
  function loadCart() { const saved = localStorage.getItem('obsidianpeak_cart'); if(saved) { cart = JSON.parse(saved); renderCartUI(); updateCartCount(); } }
  function updateCartCount() { const total = cart.reduce((sum, i) => sum + i.quantity, 0); cartCountSpan.innerText = total; }

  function renderCartUI() {
    if(!cartItemsContainer) return;
    if(cart.length === 0){ cartItemsContainer.innerHTML = '<div class="empty-cart">🏔️ Pack empty. Gear up for the summit.</div>'; cartFooter.style.display = 'none'; updateCartCount(); saveCart(); return; }
    cartFooter.style.display = 'block';
    let html = '', total = 0;
    cart.forEach(item => {
      total += item.price * item.quantity;
      html += `<div class="cart-item" data-id="${item.id}"><img class="cart-item-img" src="${item.img}" alt="${item.name}"><div class="cart-item-details"><div class="cart-item-name">${item.name}</div><div class="cart-item-price">$${item.price.toFixed(2)}</div><div class="cart-item-quantity"><button class="quantity-btn dec-qty" data-id="${item.id}">−</button><span>${item.quantity}</span><button class="quantity-btn inc-qty" data-id="${item.id}">+</button></div></div><button class="remove-item" data-id="${item.id}"><i class="fas fa-trash-alt"></i></button></div>`;
    });
    cartItemsContainer.innerHTML = html;
    cartTotalSpan.innerText = `$${total.toFixed(2)}`;
    document.querySelectorAll('.dec-qty').forEach(btn => btn.addEventListener('click', () => updateQuantity(parseInt(btn.dataset.id), -1)));
    document.querySelectorAll('.inc-qty').forEach(btn => btn.addEventListener('click', () => updateQuantity(parseInt(btn.dataset.id), 1)));
    document.querySelectorAll('.remove-item').forEach(btn => btn.addEventListener('click', () => removeFromCart(parseInt(btn.dataset.id))));
    updateCartCount(); saveCart();
  }

  function updateQuantity(id, delta) { const idx = cart.findIndex(i => i.id === id); if(idx !== -1) { const newQty = cart[idx].quantity + delta; if(newQty <= 0) cart.splice(idx,1); else cart[idx].quantity = newQty; renderCartUI(); } }
  function removeFromCart(id) { cart = cart.filter(i => i.id !== id); renderCartUI(); }

  function addToCart(productId) {
    const prod = products.find(p => p.id === productId); if(!prod) return;
    const existing = cart.find(i => i.id === productId);
    if(existing) existing.quantity += 1; else cart.push({ id: prod.id, name: prod.name, price: prod.discountPrice, quantity: 1, img: prod.img });
    renderCartUI(); updateCartCount();
    const btn = document.querySelector(`.add-btn-${productId}`);
    if(btn) { const orig = btn.innerText; btn.innerText = "✓ PACKED"; setTimeout(() => btn.innerText = orig, 700); }
    cartOverlay.classList.add('active');
  }

  function renderProducts() {
    const grid = document.getElementById('productGrid'); if(!grid) return; grid.innerHTML = '';
    products.forEach(p => {
      const disc = Math.round(((p.original - p.discountPrice)/p.original)*100);
      const card = document.createElement('div'); card.className = 'product-card';
      card.innerHTML = `<div class="card-img"><img src="${p.img}" alt="${p.alt||p.name}" loading="lazy"><div class="quick-add-layer"><button class="add-to-cart-btn add-btn-${p.id}" data-id="${p.id}">🏔️ ADD TO PACK</button></div></div><div class="product-info"><div class="product-details"><h4>${p.category}</h4><h3>${p.name}</h3></div><div class="price-block"><span class="current-price">$${p.discountPrice.toFixed(2)}</span><span class="old-price">$${p.original.toFixed(2)}</span><span style="font-size:0.6rem;color:var(--accent);display:block;">-${disc}%</span></div></div>`;
      grid.appendChild(card);
    });
    document.querySelectorAll('[class*="add-btn-"]').forEach(btn => btn.addEventListener('click', (e) => { e.preventDefault(); addToCart(parseInt(btn.dataset.id)); }));
  }

  function initTheme() { const stored = localStorage.getItem('obsidian-theme'); const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches; let theme = stored || (systemDark ? 'dark' : 'light'); document.documentElement.setAttribute('data-theme', theme); const toggle = document.getElementById('themeToggle'); if(toggle) toggle.textContent = theme === 'dark' ? '☀️' : '🌙'; }
  function toggleTheme() { const curr = document.documentElement.getAttribute('data-theme'); const next = curr === 'dark' ? 'light' : 'dark'; document.documentElement.setAttribute('data-theme', next); localStorage.setItem('obsidian-theme', next); const toggle = document.getElementById('themeToggle'); if(toggle) toggle.textContent = next === 'dark' ? '☀️' : '🌙'; }

  const modalDiv = document.getElementById('entryModal');
  const enterBtn = document.getElementById('enterBtn'), laterBtn = document.getElementById('laterBtn'), closeX = document.getElementById('closeModalBtn');
  function closeModal() { if(modalDiv) { modalDiv.classList.add('modal-fade-out'); setTimeout(() => modalDiv.style.display='none', 200); } }
  if(enterBtn) enterBtn.addEventListener('click', closeModal);
  if(laterBtn) laterBtn.addEventListener('click', closeModal);
  if(closeX) closeX.addEventListener('click', closeModal);
  if(modalDiv) modalDiv.addEventListener('click', (e) => { if(e.target === modalDiv) closeModal(); });

  if(cartIcon) cartIcon.addEventListener('click', () => cartOverlay.classList.add('active'));
  if(closeCartBtn) closeCartBtn.addEventListener('click', () => cartOverlay.classList.remove('active'));
  if(cartOverlay) cartOverlay.addEventListener('click', (e) => { if(e.target === cartOverlay) cartOverlay.classList.remove('active'); });
  document.getElementById('checkoutBtn')?.addEventListener('click', () => { alert('🏔️ OBSIDIAN PEAK: Summit confirmed. Your gear is en route.'); cart = []; renderCartUI(); cartOverlay.classList.remove('active'); });
  document.querySelectorAll('a[href^="#"]').forEach(anchor => { anchor.addEventListener('click', function(e) { const targetId = this.getAttribute('href'); if(targetId && targetId !== '#') { const el = document.querySelector(targetId); if(el) { e.preventDefault(); el.scrollIntoView({behavior:'smooth'}); } } }); });

  renderProducts(); initTheme(); loadCart(); document.getElementById('themeToggle')?.addEventListener('click', toggleTheme);
</script>

<!-- LEGAL PAGES MODAL -->
<div id="legalOverlay" style="position:fixed;inset:0;z-index:3000;background:rgba(0,0,0,0.96);backdrop-filter:blur(14px);display:none;align-items:center;justify-content:center;padding:1rem;" onclick="if(event.target===this)closeLegal()">
  <div style="background:var(--surface);border:1px solid var(--accent);max-width:720px;width:100%;max-height:88vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:1.2rem 1.5rem;border-bottom:1px solid var(--accent);display:flex;justify-content:space-between;align-items:center;flex-shrink:0;">
      <div style="display:flex;gap:1rem;">
        <button onclick="openLegal('privacy')" id="tab-privacy" style="background:none;border:none;cursor:pointer;font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;padding:0.4rem 0.8rem;transition:0.2s;" class="legal-tab">Privacy Policy</button>
        <button onclick="openLegal('terms')" id="tab-terms" style="background:none;border:none;cursor:pointer;font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;padding:0.4rem 0.8rem;transition:0.2s;" class="legal-tab">Terms of Service</button>
        <button onclick="openLegal('returns')" id="tab-returns" style="background:none;border:none;cursor:pointer;font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;padding:0.4rem 0.8rem;transition:0.2s;" class="legal-tab">Returns</button>
      </div>
      <button onclick="closeLegal()" style="background:none;border:none;font-size:1.2rem;cursor:pointer;color:var(--text-muted);">✕</button>
    </div>
    <div id="legalContent" style="overflow-y:auto;padding:2rem 1.8rem;flex:1;font-size:0.82rem;line-height:1.8;color:var(--text-soft);"></div>
  </div>
</div>

<style>
.legal-tab { color: var(--text-muted); }
.legal-tab.active { color: var(--accent-glow); border-bottom: 2px solid var(--accent); }
#legalContent h2 { font-size:1.1rem; font-weight:700; color:var(--text); margin:1.5rem 0 0.6rem; }
#legalContent h2:first-child { margin-top:0; }
#legalContent p { margin-bottom:0.8rem; }
#legalContent ul { margin: 0.5rem 0 0.8rem 1.2rem; }
#legalContent li { margin-bottom:0.3rem; }
#legalContent strong { color:var(--text); }
</style>

<script>
const legalPages = {
  privacy: `
    <h2>Privacy Policy</h2>
    <p><strong>Last updated:</strong> May 2026</p>
    <p>At <strong>OBSIDIAN PEAK</strong>, your privacy matters as much as the summit. This policy explains how we collect, use, and protect your personal information when you shop with us.</p>
    <h2>Information We Collect</h2>
    <ul>
      <li><strong>Account & Order Info:</strong> Name, email address, shipping address, billing address, and phone number when you place an order.</li>
      <li><strong>Payment Data:</strong> We do not store your full card details. Payments are processed securely through our PCI-compliant payment partners.</li>
      <li><strong>Usage Data:</strong> Pages visited, products viewed, cart activity, and browser/device information to improve your experience.</li>
      <li><strong>Cookies:</strong> We use cookies to remember your preferences (cart, theme), analyze site traffic, and deliver relevant content.</li>
    </ul>
    <h2>How We Use Your Information</h2>
    <ul>
      <li>To process and fulfill your orders and send order confirmations</li>
      <li>To provide customer support and respond to your inquiries</li>
      <li>To send promotional emails (you can opt out at any time)</li>
      <li>To improve our website, products, and services</li>
      <li>To comply with legal obligations</li>
    </ul>
    <h2>Data Sharing</h2>
    <p>We do not sell your personal information. We share data only with trusted service providers (shipping carriers, payment processors, email platforms) who are bound by confidentiality agreements.</p>
    <h2>Your Rights</h2>
    <p>You have the right to access, correct, or request deletion of your personal data at any time. Contact us at <strong>privacy@obsidianpeak.com</strong>.</p>
    <h2>Cookies</h2>
    <p>You can disable cookies through your browser settings, though some site features (such as your saved cart) may not function correctly.</p>
    <h2>Contact</h2>
    <p>For privacy-related questions, email us at <strong>privacy@obsidianpeak.com</strong> or write to us at our registered business address.</p>
  `,
  terms: `
    <h2>Terms of Service</h2>
    <p><strong>Last updated:</strong> May 2026</p>
    <p>By accessing or using the OBSIDIAN PEAK website, you agree to be bound by these Terms of Service. Please read them carefully before making a purchase.</p>
    <h2>Use of the Site</h2>
    <ul>
      <li>You must be at least 18 years old (or the age of majority in your jurisdiction) to use this site.</li>
      <li>You agree not to use the site for any unlawful purpose or in a way that violates these terms.</li>
      <li>We reserve the right to refuse service, terminate accounts, or cancel orders at our discretion.</li>
    </ul>
    <h2>Products & Pricing</h2>
    <p>All prices are listed in <strong>US Dollars (USD)</strong> and are subject to change without notice. We reserve the right to limit quantities and correct pricing errors. Sales tax may apply based on your shipping location.</p>
    <h2>Orders & Payment</h2>
    <ul>
      <li>Orders are confirmed upon successful payment processing.</li>
      <li>We accept major credit/debit cards and other payment methods as displayed at checkout.</li>
      <li>We reserve the right to cancel orders suspected of fraud or policy violations.</li>
    </ul>
    <h2>Intellectual Property</h2>
    <p>All content on this site — including logos, product images, text, and design — is the property of OBSIDIAN PEAK and may not be reproduced without written permission.</p>
    <h2>Limitation of Liability</h2>
    <p>OBSIDIAN PEAK shall not be liable for any indirect, incidental, or consequential damages arising from the use of our products or website. Our maximum liability is limited to the amount paid for the applicable order.</p>
    <h2>Governing Law</h2>
    <p>These terms are governed by the laws of the State of Colorado, United States, without regard to conflict of law principles.</p>
    <h2>Changes to Terms</h2>
    <p>We may update these terms at any time. Continued use of the site after changes constitutes acceptance of the updated terms.</p>
    <h2>Contact</h2>
    <p>Questions about these terms? Email us at <strong>legal@obsidianpeak.com</strong>.</p>
  `,
  returns: `
    <h2>Return & Refund Policy</h2>
    <p><strong>Last updated:</strong> May 2026</p>
    <p>We want your gear to perform as hard as you do. If you're not completely satisfied, here's how we handle returns and refunds.</p>
    <h2>Return Window</h2>
    <p>You may return most items within <strong>45 days</strong> of the delivery date for a full refund or exchange. Items must be in their original, unworn condition with all tags attached.</p>
    <h2>Non-Returnable Items</h2>
    <ul>
      <li>Final sale or clearance items marked as non-returnable</li>
      <li>Items that have been worn, washed, altered, or damaged after delivery</li>
      <li>Gift cards and digital products</li>
      <li>Intimate apparel and accessories for hygiene reasons</li>
    </ul>
    <h2>How to Return</h2>
    <ul>
      <li>Email <strong>returns@obsidianpeak.com</strong> with your order number and reason for return.</li>
      <li>We'll send you a prepaid return shipping label within 1–2 business days.</li>
      <li>Pack your item securely and drop it off at any designated carrier location.</li>
    </ul>
    <h2>Refunds</h2>
    <p>Once we receive and inspect your return, we'll process your refund within <strong>5–7 business days</strong>. Refunds are issued to the original payment method. Shipping costs are non-refundable unless the return is due to our error.</p>
    <h2>Exchanges</h2>
    <p>We offer free exchanges for different sizes or colors, subject to availability. Contact us at <strong>returns@obsidianpeak.com</strong> to initiate an exchange.</p>
    <h2>Damaged or Incorrect Items</h2>
    <p>If you received a damaged, defective, or incorrect item, please contact us within <strong>7 days</strong> of delivery with photos of the issue. We'll arrange a replacement or full refund at no cost to you.</p>
    <h2>Contact</h2>
    <p>For return-related questions, email <strong>returns@obsidianpeak.com</strong> or use the contact form on our website.</p>
  `
};

function openLegal(page) {
  const overlay = document.getElementById('legalOverlay');
  const content = document.getElementById('legalContent');
  overlay.style.display = 'flex';
  content.innerHTML = legalPages[page];
  content.scrollTop = 0;
  document.querySelectorAll('.legal-tab').forEach(t => t.classList.remove('active'));
  document.getElementById('tab-' + page).classList.add('active');
}

function closeLegal() {
  document.getElementById('legalOverlay').style.display = 'none';
}

document.addEventListener('keydown', (e) => { if(e.key === 'Escape') closeLegal(); });
</script>

</body>
</html>
