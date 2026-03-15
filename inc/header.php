<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php
session_start();
$data = file_get_contents("data/products.json");
$products = json_decode($data, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Marwora Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand fw-bold" href="index.php">MARWORA SHOP</a>
        <div class="d-flex align-items-center gap-3">
            <a class="btn btn-outline-dark" href="cart.php">
                <i class="bi-cart-fill me-1"></i> Cart
                <span class="badge bg-dark text-white ms-1 rounded-pill">
                    <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                </span>
            </a>
            <?php if (isset($_SESSION['user'])): ?>
                <span class="fw-bold">WELCOME, MARWORA</span>
                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

    <header class="bg-dark py-5">
        <div class="container text-center text-white">
            <h1 class="display-4 fw-bolder">MARWORA SHOP</h1>
        </div>
    </header>

    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                <?php foreach ($products as $p): ?>
                    <div class="col mb-5">
                        <div class="card h-100 shadow-sm text-center">
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                <img class="card-img-top" src="assets/<?php echo $p['image']; ?>" style="height: 200px; object-fit: contain;">
                                <div class="card-body p-4">
                                    <h5 class="fw-bolder"><?php echo $p['name']; ?></h5>
                                    $<?php echo $p['price']; ?>
                                </div>
                                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                    <div class="d-grid gap-2">
                                        <button type="submit" name="add_to_cart" class="btn btn-outline-dark">Add to Cart</button>
                                        <?php if (isset($_SESSION['user'])): ?>
                                            <div class="d-flex gap-1">
                                                <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-secondary w-50">Edit</a>
                                                <a href="delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger w-50">Delete</a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</body>
</html>