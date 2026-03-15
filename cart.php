<?php
session_start();
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    $_SESSION['cart'][] = $id;
    header("Location: index.php");
    exit();
}
$data = file_get_contents("data/products.json");
$products = json_decode($data, true);
require_once('inc/header.php');
?>

<div class="container my-5" style="min-height: 400px;">
    <h2>Your Shopping Cart</h2>
    <table class="table border mt-4">
        <thead><tr><th>Product Name</th><th>Price</th><th>Action</th></tr></thead>
        <tbody>
            <?php 
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])):
                foreach ($products as $p):
                    if (in_array($p['id'], $_SESSION['cart'])): ?>
                        <tr>
                            <td><?php echo $p['name']; ?></td>
                            <td>$<?php echo $p['price']; ?></td>
                            <td><a href="remove_from_cart.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger px-3">Remove</a></td>
                        </tr>
            <?php endif; endforeach; 
            else: ?>
                <tr><td colspan="3" class="text-center py-4">Your cart is empty!</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="text-end mt-4">
        <a href="index.php" class="btn btn-dark">Continue Shopping</a>
    </div>
</div>

<?php require_once('inc/footer.php'); ?>