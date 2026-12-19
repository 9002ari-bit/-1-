<?php
$scores = ["Tom" => 4, "Alice" => 5, "Bob" => 3];
$byName = $scores;
ksort($byName);
$byScoreDesc = $scores;
arsort($byScoreDesc);
echo "По именам:<br>";
print_r($byName);
echo "По оценкам (убывание):<br>";
print_r($byScoreDesc);