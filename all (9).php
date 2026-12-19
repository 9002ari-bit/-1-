<?php
$names = ['Баки', 'Тони', 'Тор', 'Наташа', 'Стив'];
$shuffled = $names; 
shuffle($shuffled);
echo "Исходный список:<br>";
print_r($names);
echo "Перемешанный список:<br>";
print_r($shuffled);
if ($names == $shuffled) {
echo "Порядок совпал случайно.";
} else {
echo "Порядок изменился.";
}