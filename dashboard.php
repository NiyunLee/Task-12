<?php
session_start();
// Never cache this page, so a refresh always shows the newest version
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// Session protection: redirect to login if not authenticated
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Merch catalog. Edit names and prices here.
// Prices are set to leave a healthy profit margin while staying fan-friendly.
$merch = [
    ["id" => 1,  "name" => "Cone Guy Plush",             "price" => 30.00, "color" => "#2a1d15", "image" => "images/plush.png",    "tag" => "NEW"],
    ["id" => 2,  "name" => "Puppet Master Enamel Pin",   "price" => 12.00, "color" => "#1f1b18", "image" => "images/pin.png",      "tag" => "LIMITED"],
    ["id" => 3,  "name" => "Puppet Strings Hoodie",      "price" => 48.00, "color" => "#2b2724", "image" => "images/hoodie.png",   "tag" => "NEW"],
    ["id" => 4,  "name" => "Suit & Tie Tee",             "price" => 25.00, "color" => "#262220", "image" => "images/tee.png",      "tag" => ""],
    ["id" => 5,  "name" => "Cracked Cone Hat",           "price" => 24.00, "color" => "#33231a", "image" => "images/cap.png",      "tag" => "NEW"],
    ["id" => 6,  "name" => "Cracked Crystal Cone",       "price" => 18.00, "color" => "#1a1d2b", "image" => "images/mineral.png",  "tag" => "LIMITED"],
    ["id" => 7,  "name" => "Crystal Cone Sticker Pack",  "price" => 6.00,  "color" => "#1b2530", "image" => "images/sticker.png",  "tag" => ""],
    ["id" => 8,  "name" => "Cone Guy Necktie",           "price" => 22.00, "color" => "#262220", "image" => "images/necktie.png",  "tag" => ""],
    ["id" => 9,  "name" => "Tarot Print: I. The Cone",   "price" => 15.00, "color" => "#2a1d15", "image" => "images/poster.png",   "tag" => ""],
    ["id" => 10, "name" => "Crystal Cone Charm",         "price" => 9.00,  "color" => "#1a2530", "image" => "images/keychain.png", "tag" => ""],
];
require_once __DIR__ . '/helpers.php';
$v = function ($file) { return $file . '?v=' . @filemtime(__DIR__ . '/' . $file); };
$avatar = asset_uri('logo_photo.png') ?: asset_uri('logo.png');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NiyunLee Merch - Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style><?php echo @file_get_contents(__DIR__ . '/style.css'); ?></style>
    <style>.hero-scene { background-image: url('<?php echo asset_uri('banner.png'); ?>'); }</style>
</head>
<body class="store-body">

    <!-- Top bar -->
    <header class="topbar">
        <div class="topbar-left">
            <?php if ($avatar): ?>
                <img class="logo-small" src="<?php echo $avatar; ?>" alt="NiyunLee logo">
            <?php else: ?>
                <span class="logo-small avatar-fallback">NL</span>
            <?php endif; ?>
            <span class="topbar-title">NIYUNLEE</span>
        </div>
        <div class="topbar-right">
            <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            <button class="cart-btn" id="cartToggle" type="button">CART (<span id="cartCount">0</span>)</button>
            <a class="logout-link" href="logout.php">Logout</a>
        </div>
    </header>

    <!-- Hero banner -->
    <section class="hero">
        <div class="hero-text">
            <h1>NiyunLee Official Merch</h1>
            <p>More Cones, More Cone-tent!</p>
            <span class="price-chip">Fan-friendly prices &middot; from $6</span>
        </div>
        <div class="hero-scene"></div>
    </section>

    <main class="store-main">
        <h2 class="store-heading">Dashboard &mdash; Shop</h2>

        <div class="product-grid">
            <?php foreach ($merch as $item): ?>
                <div class="product-card">
                    <div class="product-img" style="background: <?php echo htmlspecialchars($item['color']); ?>;">
                        <?php if (!empty($item['tag'])): ?>
                            <span class="new-tag"><?php echo htmlspecialchars($item['tag']); ?></span>
                        <?php endif; ?>
                        <img src="<?php echo htmlspecialchars($v($item['image'])); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div class="product-price">$<?php echo number_format($item['price'], 2); ?></div>
                        <button class="add-btn" type="button"
                                data-name="<?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>"
                                data-price="<?php echo $item['price']; ?>">ADD TO CART</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer class="store-footer">
        <span>Concept store &mdash; items are not for sale yet.</span>
        <span>Logo art by Ditzy</span>
        <span>build <?php echo build_stamp(); ?></span>
    </footer>

    <!-- Cart panel -->
    <aside class="cart-panel" id="cartPanel">
        <div class="cart-header">
            <strong>YOUR CART</strong>
            <button type="button" id="cartClose" class="cart-close">X</button>
        </div>
        <div id="cartItems" class="cart-items"></div>
        <div class="cart-footer">
            <div class="cart-total">Total: <span id="cartTotal">$0.00</span></div>
            <button type="button" id="checkoutBtn" class="checkout-btn">CHECKOUT</button>
            <p id="checkoutMsg" class="checkout-msg"></p>
        </div>
    </aside>

    <script>
        // Simple front-end cart (kept in memory only; no payments are processed)
        var cart = [];

        function renderCart() {
            var list = document.getElementById("cartItems");
            var total = 0, count = 0;
            list.innerHTML = "";

            if (cart.length === 0) {
                list.innerHTML = "<p class='cart-empty'>Your cart is empty.</p>";
            }

            cart.forEach(function (item, i) {
                total += item.price * item.qty;
                count += item.qty;
                var row = document.createElement("div");
                row.className = "cart-row";

                var label = document.createElement("span");
                label.textContent = item.name + " x" + item.qty;

                var price = document.createElement("span");
                price.textContent = "$" + (item.price * item.qty).toFixed(2);

                var remove = document.createElement("button");
                remove.type = "button";
                remove.className = "remove-btn";
                remove.textContent = "X";
                remove.addEventListener("click", function () {
                    cart.splice(i, 1);
                    renderCart();
                });

                row.appendChild(label);
                row.appendChild(price);
                row.appendChild(remove);
                list.appendChild(row);
            });

            document.getElementById("cartTotal").textContent = "$" + total.toFixed(2);
            document.getElementById("cartCount").textContent = count;
        }

        document.querySelectorAll(".add-btn").forEach(function (btn) {
            btn.addEventListener("click", function () {
                var name = btn.getAttribute("data-name");
                var price = parseFloat(btn.getAttribute("data-price"));
                var found = cart.find(function (c) { return c.name === name; });
                if (found) { found.qty++; } else { cart.push({ name: name, price: price, qty: 1 }); }
                renderCart();
                document.getElementById("cartPanel").classList.add("open");
            });
        });

        document.getElementById("cartToggle").addEventListener("click", function () {
            document.getElementById("cartPanel").classList.toggle("open");
        });
        document.getElementById("cartClose").addEventListener("click", function () {
            document.getElementById("cartPanel").classList.remove("open");
        });
        document.getElementById("checkoutBtn").addEventListener("click", function () {
            document.getElementById("checkoutMsg").textContent =
                cart.length === 0 ? "Add something to your cart first."
                                  : "Checkout is not enabled. This is a concept preview.";
        });

        renderCart();
    </script>
</body>
</html>
