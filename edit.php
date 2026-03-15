<?php require_once('inc/header.php'); ?>

<?php
$json_data = file_get_contents("data/products.json");
$products = json_decode($json_data, true);
$id = $_GET['id'];
$product_index = -1;

foreach ($products as $index => $product) {
    if ($product['id'] == $id) {
        $product_index = $index;
        break;
    }
}

$p = $products[$product_index];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $products[$product_index]['name'] = $_POST['name'];
    $products[$product_index]['price'] = $_POST['price'];

    file_put_contents("data/products.json", json_encode($products, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit();
}
?>

<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Edit Product</h1>
        </div>
    </div>
</header>

<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="POST" class="card p-4 shadow-sm">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $p['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Price ($)</label>
                        <input type="number" name="price" class="form-control" value="<?php echo $p['price']; ?>" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Update Product</button>
                        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>