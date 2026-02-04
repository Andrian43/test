<?php
function denseRanking($scores, $gitsScores) {
  
    $unique = array_values(array_unique($scores));
    $hasil = [];

    foreach ($gitsScores as $score) {
        $rank = 1;
        foreach ($unique as $u) {
            if ($score < $u) {
                $rank++;
            } else {
                break;
            }
        }
        $hasil[] = $rank;
    }

    return $hasil;
}


echo "Masukkan jumlah pemain: ";
$n = intval(trim(fgets(STDIN)));

echo "Masukkan skor pemain: ";
$scores = array_map('intval', explode(" ", trim(fgets(STDIN))));

echo "Masukkan jumlah permainan GITS: ";
$m = intval(trim(fgets(STDIN)));

echo "Masukkan skor GITS: ";
$gitsScores = array_map('intval', explode(" ", trim(fgets(STDIN))));

$result = denseRanking($scores, $gitsScores);

echo "Output: " . implode(" ", $result);

?>