<?php
session_start();
include 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT p.*, c.category_name FROM products p
     JOIN categories c ON p.category_id = c.category_id
     WHERE p.product_id = $id"));

if(!$product) {
    header("Location: products.php");
    exit();
}

$stock = (int)($product['stock'] ?? 0);
if($stock <= 0)      { $sc = 'stock-out'; $st = 'Out of Stock'; }
elseif($stock <= 10) { $sc = 'stock-low'; $st = 'Only ' . $stock . ' left'; }
else                 { $sc = 'stock-in';  $st = 'In Stock'; }

$sizes_arr = (!empty($product['sizes'])) ? explode(',', $product['sizes']) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($product['product_name']) ?> - Vastra by Phuyal</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Segoe UI',sans-serif; background:#f5f5f5; color:#222; }

    .topbar { background:#111; color:#ccc; font-size:13px; text-align:center; padding:7px; }

    nav {
      background:#fff; display:flex; align-items:center;
      justify-content:space-between; padding:14px 40px;
      box-shadow:0 2px 8px rgba(0,0,0,0.08);
      position:sticky; top:0; z-index:100;
    }
    .logo { font-size:26px; font-weight:800; color:#111; text-decoration:none; }
    .logo span { color:#e94560; }
    .nav-links { display:flex; gap:28px; list-style:none; }
    .nav-links a { text-decoration:none; color:#333; font-size:15px; font-weight:500; }
    .nav-links a:hover, .nav-links a.active { color:#e94560; }
    .nav-right { display:flex; align-items:center; gap:18px; }
    .nav-right a { text-decoration:none; color:#333; font-size:14px; font-weight:500; }
    .nav-right a:hover { color:#e94560; }
    .cart-btn { background:#e94560; color:#fff !important; padding:8px 18px; border-radius:6px; font-weight:600 !important; }

    .detail-wrap { max-width:1100px; margin:0 auto; padding:30px 40px; }
    .back-link { display:inline-block; margin-bottom:18px; color:#888; text-decoration:none; font-size:14px; }
    .back-link:hover { color:#e94560; }

    .detail-card {
      background:#fff; border-radius:14px; padding:30px;
      box-shadow:0 2px 12px rgba(0,0,0,0.08);
      display:grid; grid-template-columns:1fr 1fr; gap:36px;
    }
    .detail-img {
      width:100%; aspect-ratio:1/1; background:#f0f0f0;
      border-radius:12px; overflow:hidden;
      display:flex; align-items:center; justify-content:center; font-size:90px;
    }
    .detail-img img { width:100%; height:100%; object-fit:cover; }

    .cat-tag {
      display:inline-block; background:#fde8ec; color:#e94560;
      font-size:11px; font-weight:700; padding:4px 12px;
      border-radius:20px; text-transform:uppercase; margin-bottom:12px;
    }
    .detail-info h1 { font-size:28px; font-weight:800; margin-bottom:10px; }
    .detail-price { font-size:28px; font-weight:800; color:#e94560; margin-bottom:14px; }

    .stock-badge { display:inline-block; font-size:12px; font-weight:700; padding:4px 12px; border-radius:20px; margin-bottom:18px; }
    .stock-in  { background:#d4edda; color:#155724; }
    .stock-low { background:#fff3cd; color:#856404; }
    .stock-out { background:#f8d7da; color:#721c24; }

    .label { font-size:13px; font-weight:700; color:#555; margin-bottom:8px; }
    .size-row { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px; }
    .size-pill { border:1.5px solid #ddd; border-radius:8px; padding:6px 14px; font-size:13px; font-weight:600; color:#333; }

    .desc-box { margin-bottom:24px; }
    .desc-box p { font-size:14px; color:#555; line-height:1.8; }

    .buy-row { display:flex; gap:12px; align-items:center; flex-wrap:wrap; }
    .qty-input {
      width:80px; padding:12px; border:1.5px solid #ddd; border-radius:9px;
      font-size:15px; text-align:center; outline:none;
    }
    .qty-input:focus { border-color:#e94560; }
    .add-btn {
      flex:1; min-width:180px; background:#e94560; color:#fff;
      border:none; padding:14px 24px; border-radius:9px;
      font-size:16px; font-weight:700; cursor:pointer;
    }
    .add-btn:hover { background:#c73652; }
    .add-btn.disabled { background:#bbb; cursor:not-allowed; text-align:center; display:block; }

    footer { background:#111; color:#aaa; text-align:center; padding:24px; font-size:13px; margin-top:40px; }
    footer span { color:#e94560; }

    @media (max-width:800px) {
      .detail-card { grid-template-columns:1fr; }
      .detail-wrap { padding:20px; }
      nav { padding:14px 20px; }
    }
  </style>
</head>
<body>

<div class="topbar">
  🚚 Free Delivery on orders over Rs. 2000 &nbsp;|&nbsp;
  <?php if(isset($_SESSION['user_id'])): ?>
    Welcome, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> &nbsp;|&nbsp;
    <a href="logout.php" style="color:#e94560;">Logout</a>
  <?php else: ?>
    <a href="login.php" style="color:#e94560;">Login</a> /
    <a href="register.php" style="color:#e94560;">Register</a>
  <?php endif; ?>
</div>

<nav>
  <a href="index.php" class="logo">Vastra<span>.</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="products.php" class="active">Shop</a></li>
    <li><a href="products.php?cat=1">Men</a></li>
    <li><a href="products.php?cat=2">Women</a></li>
    <li><a href="products.php?cat=3">Kids</a></li>
    <li><a href="about.php">About Us</a></li>
  </ul>
  <div class="nav-right">
    <?php if(isset($_SESSION['user_id'])): ?>
      <a href="profile.php">My Account</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
    <a href="cart.php" class="cart-btn">🛒 Cart
      <?php
        $cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
        if($cart_count > 0) echo "($cart_count)";
      ?>
    </a>
  </div>
</nav>

<div class="detail-wrap">
  <a href="products.php" class="back-link">← Back to Shop</a>

  <div class="detail-card">
    <div class="detail-img">
      <?php if(!empty($product['image']) && file_exists('images/' . $product['image'])): ?>
        <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>">
      <?php else: ?>
        👕
      <?php endif; ?>
    </div>

    <div class="detail-info">
      <span class="cat-tag"><?= htmlspecialchars($product['category_name']) ?></span>
      <h1><?= htmlspecialchars($product['product_name']) ?></h1>
      <div class="detail-price">Rs. <?= number_format($product['price'], 0) ?></div>
      <span class="stock-badge <?= $sc ?>"><?= $st ?></span>

      <?php if(!empty($sizes_arr)): ?>
        <div class="label">Available Sizes</div>
        <div class="size-row">
          <?php foreach($sizes_arr as $sz): if(trim($sz) == '') continue; ?>
            <span class="size-pill"><?= htmlspecialchars(trim($sz)) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="desc-box">
        <div class="label">Description</div>
        <?php if(!empty(trim($product['description'] ?? ''))): ?>
          <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <?php else: ?>
          <p>No description available for this product.</p>
        <?php endif; ?>
      </div>

      <?php if($stock > 0): ?>
        <form method="GET" action="cart.php" class="buy-row">
          <input type="hidden" name="add" value="<?= (int)$product['product_id'] ?>">
          <input type="number" name="qty" value="1" min="1" max="<?= $stock ?>" class="qty-input">
          <button type="submit" class="add-btn">🛒 Add to Cart</button>
        </form>
      <?php else: ?>
        <span class="add-btn disabled">❌ Out of Stock</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<footer>
  <p>&copy; 2026 <span>Vastra by Phuyal</span>. All rights reserved. | Made with ❤️ in Nepal</p>
</footer>

</body>
</html>