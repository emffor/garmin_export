<?php
require 'vendor/autoload.php';
use League\Csv\Reader;

$csv = Reader::createFromPath('treino.csv', 'r');
$csv->setHeaderOffset(0);
$csv->skipEmptyRecords();

echo "=== Lendo CSV ===\n";
foreach ($csv as $row) {
    foreach ($row as $key => $data) {
        if (!empty($data)) {
            echo "Coluna: $key\n";
            echo "Conteúdo: $data\n\n";
        }
    }
}

// Testar regex
$testData = $row['Monday'] ?? '';
$regex = '/(running|swimming|cycling|custom)/';
$result = preg_grep($regex, explode("\n", $testData));
echo "=== Regex Match ===\n";
print_r($result);
