<?php
session_start();
$data = file_get_contents("data/products.json");
$products = json_decode($data, true);
require_once('inc/header.php');
?>

<header class="bg-dark py-5">
    <div class="container text-center text-white">
        <h1 class="display-4 fw-bolder">MARWORA SHOP</h1>
        <p class="lead fw-normal text-white-50 mb-0">Discover Our Collection</p>
    </div>
</header>

<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php foreach ($products as $p): ?>
                <div class="col mb-5">
                    <div class="card h-100 shadow-sm text-center">
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                            <img class="card-img-top" src="assets/<?php echo $p['image']; ?>" style="height: 200px; object-fit: contain; background-color: #f8f9fa;">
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

<?php require_once('inc/footer.php'); ?>