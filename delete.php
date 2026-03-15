<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = file_get_contents("data/products.json");
    $products = json_decode($data, true);

    foreach ($products as $key => $product) {
        if ($product['id'] == $id) {
            unset($products[$key]);
        }
    }

    $products = array_values($products);
    file_put_contents("data/products.json", json_encode($products, JSON_PRETTY_PRINT));
}

header("Location: index.php");
exit();