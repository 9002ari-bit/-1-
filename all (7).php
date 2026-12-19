<?php
$products = ["Хлеб" => 50, "Сок" => 120, "Молоко" => 90];
arsort($products);
foreach ($products as $name => $price) {
echo "$name - $price руб.<br>";
}