<?php
$prices = [450, 100, 700, 250, 50];
$asc = $prices;
sort($asc);
$desc = $prices;
rsort($desc);
echo "Исходный массив:<br>";
print_r($prices);
echo "По возрастанию:<br>";
print_r($asc);
echo "По убыванию:<br>";
print_r($desc);