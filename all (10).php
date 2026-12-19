<?php
$prices = ["Хлеб" => "50", "Сок" => "ошибка", "Молоко" => "90.5", "Чай" => "120"];
$filteredPrices = [];
foreach ($prices as $name => $priceStr) {
if (!is_numeric($priceStr)) continue;
$priceFloat = (float)$priceStr;
if ($priceFloat <= 0) continue; 
$filteredPrices[$name] = $priceFloat;
}
asort($filteredPrices);
echo "Ожидаемый результат:<br>";
foreach ($filteredPrices as $name => $price) {
    echo "$name – $price<br>";
}
echo "Количество товаров: " . count($filteredPrices);