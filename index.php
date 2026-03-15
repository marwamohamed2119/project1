<?php
session_start();
$json_data = file_get_contents("data/products.json");
$products = json_decode($json_data, true);
require_once('inc/header.php'); 
?>
<header class="bg-dark py-5">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bolder">MARWORA SHOP</h1>
        <p class="lead mb-0">Discover Our Collection</p>
    </div>
</header>

<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-3 justify-content-center">
            <?php foreach ($products as $p): ?>
                <div class="col mb-5">
                    <div class="card h-100 shadow-sm text-center">
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                            <img class="card-img-top p-3" src="assets/<?php echo $p['image']; ?>" style="height: 250px; object-fit: contain;">
                            <div class="card-body">
                                <h5 class="fw-bolder"><?php echo $p['name']; ?></h5>
                                <p class="text-muted">$<?php echo $p['price']; ?></p>
                            </div>
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <button type="submit" name="add_to_cart" class="btn btn-outline-dark w-100">Add to Cart</button>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <div class="d-flex gap-1 mt-2">
                                        <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-secondary w-50">Edit</a>
                                        <a href="delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger w-50">Delete</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>