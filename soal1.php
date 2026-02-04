<?php

function generateOEIS($n) {
    $result = [];

    for ($i = 0; $i < $n; $i++) {
        // Rumus: (i^2 + i + 2) / 2
        $value = ($i * $i + $i + 2) / 2;
        $result[] = $value;
    }

    return implode("-", $result);
}

echo "Masukkan jumlah angka (n): ";
$input = trim(fgets(STDIN));

if (is_numeric($input)) {
    echo "Output: " . generateOEIS((int)$input);
} else {
    echo "Mohon masukkan angka yang valid.";
}

?>