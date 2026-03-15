<?php 
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $json_data = file_get_contents("data/products.json");
    $products = json_decode($json_data, true);

    $image_name = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "assets/" . $image_name);

    $new_product = [
        "id" => count($products) > 0 ? max(array_column($products, 'id')) + 1 : 1,
        "name" => $_POST['name'],
        "price" => $_POST['price'],
        "image" => $image_name
    ];

    $products[] = $new_product;
    file_put_contents("data/products.json", json_encode($products, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit();
}
?>

<?php require_once('inc/header.php'); ?>

<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
                    <h3 class="mb-4">Add New Product</h3>
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Save Product</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>