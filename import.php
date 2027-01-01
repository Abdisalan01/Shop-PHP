<?php
require_once "config.php";

$json = '[
{"name":"Tea","price":2.50,"quantity":30}, 
{"name":"Milk","price":1.20,"quantity":15}
]';
$products = json_decode($json, true);

foreach ($products as $product) {
    $name = $con->real_escape_string($product["name"]);
    $price = (float)$product["price"];
    $quantity = (int)$product["quantity"];

    $sql = "INSERT INTO products (name, category, price, quantity)
            VALUES ('$name', '', $price, $quantity)";
    if (!$con->query($sql)) {
        die("Import failed: " . $con->error);
    }
}

echo "Products imported successfully.";
