<?php
$languages = ["PHP", "JavaScript", "Python", "Java"];
echo "Количество элементов: " . count($languages) . "<br>";
unset($languages[1]); 
echo "После удаления количество элементов: " . count($languages) . "<br>";
foreach ($languages as $key => $value) {
    echo "Ключ: $key, Значение: $value<br>";
}