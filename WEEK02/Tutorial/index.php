<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

<h1>Week 2 - Advanced PHP</h1>

<?php


// Exercise 1 Create the following indexed array of product categories and display each value with foreach:

require_once 'function.php';
 echo "<h2>Exercise 1</h2>";

 $categories = ["Laptops", "Phones", "Accessories", "Audio"];

foreach ($categories as $category) {
    echo $category . "<br>";
}

// Exercise 2 Create one product as an associative array. Use meaningful keys for the product fields.


echo "<h2>Exercise 2</h2>";

$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];

echo "Name: {$product['name']}<br>";
echo "Price: {$product['price']}<br>";
echo "Stock: {$product['stock']}<br>";

$products = [
    [
        "id" => 101,
        "name" => "Wireless Mouse",
        "category" => "Accessories",
        "price" => 850,
        "stock" => 12
    ],
    [
        "id" => 102,
        "name" => "USB-C Cable",
        "category" => "Accessories",
        "price" => 350,
        "stock" => 25
    ],
    [
        "id" => 103,
        "name" => "Gaming Keyboard",
        "category" => "Accessories",
        "price" => 2500,
        "stock" => 8
    ],
    [
        "id" => 104,
        "name" => "Bluetooth Speaker",
        "category" => "Audio",
        "price" => 3200,
        "stock" => 5
    ],
    [
        "id" => 105,
        "name" => "Laptop Bag",
        "category" => "Accessories",
        "price" => 950,
        "stock" => 15
    ]
];

echo "<h2>Exercise 3 & 4</h2>";

foreach ($products as $p) {
    echo "Name: {$p['name']}<br>";
    echo "Category: {$p['category']}<br>";
    echo "Price: {$p['price']}<br>";
    echo "Stock: {$p['stock']}<br><br>";
}

echo "<h2>Exercise 5</h2>";

$expensiveProducts = array_filter($products, function ($p) {
    return $p['price'] > 500;
});

foreach ($expensiveProducts as $p) {
    echo $p['name'] . " - " . $p['price'] . "<br>";
}

echo "<h2>Exercise 6</h2>";

$lowStockProducts = array_filter($products, function ($p) {
    return $p['stock'] < 10;
});

foreach ($lowStockProducts as $p) {
    echo $p['name'] . " - Stock: " . $p['stock'] . "<br>";
}

echo "<h2>Exercise 7</h2>";

$productNames = array_map(function ($p) {
    return $p['name'];
}, $products);

foreach ($productNames as $name) {
    echo $name . "<br>";
}

echo "<h2>Exercise 8</h2>";

$productDisplayStrings = array_map(function ($p) {
    return $p['name'] . " - Rs. " . $p['price'];
}, $products);

foreach ($productDisplayStrings as $item) {
    echo $item . "<br>";
}

echo "<h2>Exercise 9</h2>";

$totalValue = array_reduce($products, function ($carry, $p) {
    return $carry + ($p['price'] * $p['stock']);
}, 0);

echo "Total Stock Value: Rs. " . number_format($totalValue);

echo "<h2>Exercise 10</h2>";

$productCount = array_reduce($products, function ($carry, $p) {
    return $p['stock'] > 0 ? $carry + 1 : $carry;
}, 0);

echo "<br>Products In Stock: " . $productCount;

echo "<h2>Exercise 11</h2>";

$reversedProducts = array_reverse($products);

foreach ($reversedProducts as $p) {
    echo $p['name'] . "<br>";
}

echo "<h2>Exercise 12</h2>";

foreach ($products as $p) {
    echo $p['name'] . " - " . formatPrice($p['price']) . "<br>";
}

echo "<h2>Exercise 13</h2>";

$under1000 = getProductsUnderPrice($products, 1000);

foreach ($under1000 as $p) {
    echo $p['name'] . " - " . formatPrice($p['price']) . "<br>";
}

echo "<h2>Exercise 14</h2>";
echo "Functions loaded successfully using require_once.";

?>

</body>
</html>