<?php
require_once "config.php";
require_once "crud.php";

$countResult = $con->query("SELECT COUNT(*) AS product_count FROM products");
$products = ReadAll($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="table-page">
    <?php if (!$countResult): ?>
        <p class="table-error">Database error: <?= htmlspecialchars($con->error) ?></p>
    <?php elseif (!$products["status"]): ?>
        <p class="table-error"><?= htmlspecialchars($products["message"]) ?></p>
    <?php else: ?>
        <?php
        $countRow = $countResult->fetch_assoc();
        $totalValue = 0;
        foreach ($products["data"] as $product) {
            $totalValue += (float)$product["price"] * (int)$product["quantity"];
        }
        ?>
        <section class="products-card">
            <p class="summary">
                Products: <?= htmlspecialchars((string)$countRow["product_count"]) ?>
                | Total value: <?= sprintf("%.2f", $totalValue) ?>
            </p>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products["data"] as $product): ?>
                        <tr class="<?= (int)$product["quantity"] < 5 ? "low" : "" ?>">
                            <td><?= htmlspecialchars((string)$product["id"]) ?></td>
                            <td><?= htmlspecialchars($product["name"]) ?></td>
                            <td><?= htmlspecialchars((string)$product["category"]) ?></td>
                            <td><?= htmlspecialchars((string)$product["price"]) ?></td>
                            <td><?= htmlspecialchars((string)$product["quantity"]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endif; ?>
</body>
</html>
