<?php
require_once 'config/db.php';

// load 4 latest products for "Featured"
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
$featured = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<style>
.hero-section {
    background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
    color: #fff;
    border-radius: 1rem;
    padding: 3rem 2rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 2rem;
}
.hero-text h1 {
    font-size: 2.4rem;
    font-weight: 700;
}
.hero-text p {
    font-size: 1rem;
    max-width: 480px;
}
.hero-badge {
    background: rgba(0,0,0,0.2);
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    font-size: 0.8rem;
}
.hero-cta .btn {
    min-width: 160px;
}
.hero-illustration {
    flex: 1 1 260px;
    text-align: center;
}
.hero-illustration img {
    max-width: 260px;
}
.section-title {
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.section-subtitle {
    color: #6c757d;
    margin-bottom: 1.5rem;
}
.benefit-card {
    border: none;
    border-radius: 0.75rem;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}
.benefit-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
}
.product-card-home {
    border: none;
    border-radius: 0.75rem;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.product-card-home:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 26px rgba(0,0,0,0.14);
}
</style>

<!-- HERO -->
<div class="hero-section mb-4">
    <div class="hero-text flex-grow-1">
        <div class="hero-badge mb-2">
            Accessible • Assistive • Adapted for you
        </div>
        <h1 class="mb-3">Accessible shopping for every body.</h1>
        <p class="mb-4">
            Discover wheelchairs, ramps, braille devices and more. 
            Share your exact measurements while ordering so products arrive ready to use.
        </p>
        <div class="hero-cta d-flex flex-wrap gap-2">
            <a href="products.php" class="btn btn-warning btn-lg">
                Start shopping
            </a>
            <a href="my_orders.php" class="btn btn-outline-light btn-lg">
                View my orders
            </a>
        </div>
    </div>
    <div class="hero-illustration">
        <img src="assets/images/hero-accessible.png" alt="Accessible ecommerce">
    </div>
</div>

<!-- WHY ADAPTIQUE -->
<div class="mb-4">
    <h3 class="section-title">Why Adaptique?</h3>
    <p class="section-subtitle">Designed especially for disabled users and caregivers.</p>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card benefit-card h-100 p-3">
                <div class="benefit-icon bg-primary text-white mb-2">
                    <span class="bi bi-rulers"></span>
                </div>
                <h5>Custom measurements</h5>
                <p class="mb-0 small">
                    Add wheelchair sizes, ramp lengths and door heights directly in the order form so items fit your space.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card benefit-card h-100 p-3">
                <div class="benefit-icon bg-success text-white mb-2">
                    <span class="bi bi-bag-check"></span>
                </div>
                <h5>Simple COD checkout</h5>
                <p class="mb-0 small">
                    No online payment needed. Place orders with cash‑on‑delivery and clear delivery instructions.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card benefit-card h-100 p-3">
                <div class="benefit-icon bg-info text-white mb-2">
                    <span class="bi bi-universal-access"></span>
                </div>
                <h5>Curated assistive products</h5>
                <p class="mb-0 small">
                    Only accessibility and assistive items, easy to filter and compare without distraction.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- FEATURED PRODUCTS -->
<div class="mb-4">
    <h3 class="section-title">Featured products</h3>
    <p class="section-subtitle">Recently added items ready for custom sizing.</p>
    <div class="row g-3">
        <?php if ($featured): ?>
            <?php foreach ($featured as $p): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card product-card-home h-100">
                        <?php if ($p['image']): ?>
                            <img src="assets/images/<?= htmlspecialchars($p['image']) ?>"
                                 class="card-img-top"
                                 style="height:180px;object-fit:cover;">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-1"><?= htmlspecialchars($p['name']) ?></h6>
                            <p class="small text-muted flex-grow-1">
                                <?= htmlspecialchars(mb_strimwidth($p['description'],0,70,'…')) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success">
                                    ₹<?= number_format($p['price'],2) ?>
                                </span>
                                <form method="post" action="add_to_cart.php">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <button class="btn btn-sm btn-primary">Add</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">
                    No products yet. Add some from the admin panel.
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="mt-3">
        <a href="products.php" class="btn btn-outline-primary">View all products</a>
    </div>
</div>

<!-- INFO STRIP -->
<div class="row g-3 mb-2">
    <div class="col-md-4">
        <div class="p-3 bg-light rounded">
            <strong>Need help ordering?</strong><br>
            <small>Caregivers can log in and place orders on behalf of users.</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 bg-light rounded">
            <strong>Accessible design.</strong><br>
            <small>Simple layout, large buttons, keyboard‑friendly navigation.</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 bg-light rounded">
            <strong>Track your orders.</strong><br>
            <small>Check status in “My Orders” any time.</small>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
