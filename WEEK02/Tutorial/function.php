
<?php

// Function 1: Format price
function formatPrice($price) {
    return "Rs. " . number_format($price);
}

// Function 2: Get products under a specific price
function getProductsUnderPrice(array $products, int $maxPrice): array {
    return array_filter($products, fn($p) => $p["price"] <= $maxPrice);
}

?>
