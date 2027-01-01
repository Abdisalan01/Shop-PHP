<?php
require_once "config.php";

function CreateProduct($con)
{
    // 1. Ka qaado xogta form-ka
    $name = $con->real_escape_string(trim($_POST["name"] ?? ""));
    $category = $con->real_escape_string(trim($_POST["category"] ?? ""));
    $price = (float)($_POST["price"] ?? 0);
    $quantity = (int)($_POST["quantity"] ?? 0);

    // 2. Hubi xeerarka dukaanka
    if ($name == "" || $price <= 0 || $quantity < 0) {
        return [
            "status" => false,
            "message" => "Name, a price greater than 0, and a quantity of 0 or more are required"
        ];
    }

    // 3. Hubi in magacu hore u jiray
    $check = $con->query("SELECT id FROM products WHERE name = '$name'");
    if ($check->num_rows > 0) {
        return [
            "status" => false,
            "message" => "Product already exists"
        ];
    }

    // 4. Ku dar, kadibna soo celi natiijada
    $sql = "INSERT INTO products (name, category, price, quantity)
            VALUES ('$name', '$category', $price, $quantity)";
    if ($con->query($sql)) {
        return [
            "status" => true,
            "message" => "Product added successfully"
        ];
    }
    return [
        "status" => false,
        "message" => "Failed to add product"
    ];
}

function UpdateProduct($con)
{
    // 1. Ka qaado xogta form-ka
    $id = (int)($_POST["id"] ?? 0);
    $name = $con->real_escape_string(trim($_POST["name"] ?? ""));
    $category = $con->real_escape_string(trim($_POST["category"] ?? ""));
    $price = (float)($_POST["price"] ?? 0);
    $quantity = (int)($_POST["quantity"] ?? 0);

    // 2. Hubi xeerarka dukaanka
    if ($name == "" || $price <= 0 || $quantity < 0) {
        return [
            "status" => false,
            "message" => "Name, a price greater than 0, and a quantity of 0 or more are required"
        ];
    }

    // 3. Hubi in product-ku jiro
    $check = $con->query("SELECT id FROM products WHERE id = $id");
    if ($check->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Product not found"
        ];
    }

    // 4. Cusboonaysii, kadibna soo celi natiijada
    $sql = "UPDATE products SET name = '$name', category = '$category',
            price = $price, quantity = $quantity WHERE id = $id";
    if ($con->query($sql)) {
        return [
            "status" => true,
            "message" => "Product updated successfully"
        ];
    }
    return [
        "status" => false,
        "message" => "Failed to update product"
    ];
}

function DeleteProduct($con)
{
    // 1. Ka qaado ID-ga form-ka
    $id = (int)($_POST["id"] ?? 0);

    // 2. Hubi in product-ku jiro
    $check = $con->query("SELECT id FROM products WHERE id = $id");
    if ($check->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Product not found"
        ];
    }

    // 3. Tirtir, kadibna soo celi natiijada
    $sql = "DELETE FROM products WHERE id = $id";
    if ($con->query($sql)) {
        return [
            "status" => true,
            "message" => "Product deleted"
        ];
    }
    return [
        "status" => false,
        "message" => "Failed to delete product"
    ];
}

function readone($con)
{
    // 1. Ka qaado ID-ga form-ka
    $id = (int)($_POST["id"] ?? 0);

    // 2. Raadi product-ka
    $sql = "SELECT id, name, category, price, quantity FROM products WHERE id = $id";
    $result = $con->query($sql);

    // 3. Haddii aan la helin
    if ($result->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Product not found"
        ];
    }

    // 4. Haddii la helay
    return [
        "status" => true,
        "message" => "Product found",
        "data" => $result->fetch_assoc()
    ];
}

function ReadAll($con)
{
    // 1. Qor SQL-ka oo fuli
    $sql = "SELECT id, name, category, price, quantity FROM products ORDER BY id";
    $result = $con->query($sql);

    // 2. Products-ka ku ururi array
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    // 3. Soo celi jawaabta
    return [
        "status" => true,
        "message" => $result->num_rows . " Products retrieved successfully",
        "data" => $products
    ];
}

function readname($con)
{
    // 1. Ka qaado magaca form-ka
    $name = $con->real_escape_string(trim($_POST["name"] ?? ""));
    if ($name == "") {
        return [
            "status" => false,
            "message" => "Enter a product name to search"
        ];
    }

    // 2. Raadi magacyada u eg
    $sql = "SELECT * FROM products WHERE name LIKE '%$name%'";
    $result = $con->query($sql);

    // 3. Haddii aan la helin
    if ($result->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Product not found"
        ];
    }

    // 4. Haddii la helay, ku ururi array
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return [
        "status" => true,
        "message" => "Products found",
        "data" => $products
    ];
}

function SellProduct($con)
{
    // 1. Ka qaado ID-ga iyo tirada la iibiyay
    $id = (int)($_POST["id"] ?? 0);
    $quantitySold = (int)($_POST["quantity"] ?? 0);

    if ($quantitySold <= 0) {
        return [
            "status" => false,
            "message" => "Quantity sold must be greater than 0"
        ];
    }

    // 2. Soo qaado tirada taalla dukaanka
    $result = $con->query("SELECT quantity FROM products WHERE id = $id");
    if ($result->num_rows == 0) {
        return [
            "status" => false,
            "message" => "Product not found"
        ];
    }
    $product = $result->fetch_assoc();

    // 3. Hubi in tiradu ku filan tahay
    if ($quantitySold > $product["quantity"]) {
        return [
            "status" => false,
            "message" => "Not enough stock"
        ];
    }

    // 4. Ka jar tirada la iibiyay
    $sql = "UPDATE products SET quantity = quantity - $quantitySold WHERE id = $id";
    if ($con->query($sql)) {
        return [
            "status" => true,
            "message" => "Product sold successfully"
        ];
    }
    return [
        "status" => false,
        "message" => "Failed to sell product"
    ];
}

function StockReport($con)
{
    // 1. Hal query oo leh COUNT, SUM iyo MAX
    $sql = "SELECT COUNT(*) AS products,
                   SUM(quantity) AS items,
                   SUM(price * quantity) AS total_value,
                   MAX(price) AS highest_price
            FROM products";
    $result = $con->query($sql);
    $row = $result->fetch_assoc();

    // 2. Soo celi warbixinta (?? "0" waa marka table-ku madhan yahay)
    return [
        "status" => true,
        "message" => "Stock report",
        "data" => [
            "products" => $row["products"],
            "items" => $row["items"] ?? "0",
            "total_value" => $row["total_value"] ?? "0",
            "highest_price" => $row["highest_price"] ?? "0"
        ]
    ];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // header-ku halkan ayuu ku jiraa, sababtoo ah table.php (HTML) ayaa faylkan isticmaala
    header("Content-Type: application/json");
    $action = $_POST["action"] ?? "";

    if ($action == "createproduct") {
        $response = CreateProduct($con);
    } elseif ($action == "updateproduct") {
        $response = UpdateProduct($con);
    } elseif ($action == "deleteproduct") {
        $response = DeleteProduct($con);
    } elseif ($action == "readone") {
        $response = readone($con);
    } elseif ($action == "readall") {
        $response = ReadAll($con);
    } elseif ($action == "readname") {
        $response = readname($con);
    } elseif ($action == "sellproduct") {
        $response = SellProduct($con);
    } elseif ($action == "report") {
        $response = ["report" => StockReport($con)];
    } else {
        $response = ["status" => false, "message" => "Invalid action"];
    }

    echo json_encode($response, JSON_PRETTY_PRINT);
}
?>
