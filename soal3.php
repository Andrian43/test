<?php

function highestPalindrome($s, $k) {
    $changed = [];
    $s = makePalindrome($s, 0, strlen($s) - 1, $k, $changed);
    if ($s === "-1") return "-1";
    return maximizePalindrome($s, 0, strlen($s) - 1, $k, $changed);
}

function makePalindrome($s, $l, $r, &$k, &$changed) {
    if ($l >= $r) return $s;

    if ($s[$l] !== $s[$r]) {
        if ($k <= 0) return "-1";
        $max = ($s[$l] > $s[$r]) ? $s[$l] : $s[$r];
        $s[$l] = $max;
        $s[$r] = $max;
        $changed[$l] = true;
        $k--;
    }

    return makePalindrome($s, $l + 1, $r - 1, $k, $changed);
}

function maximizePalindrome($s, $l, $r, &$k, &$changed) {
    if ($l > $r || $k <= 0) return $s;

    if ($l == $r) {
        if ($k > 0 && $s[$l] !== '9') {
            $s[$l] = '9';
            $k--;
        }
        return $s;
    }

    if ($s[$l] !== '9') {
        if (isset($changed[$l]) && $k >= 1) {
            $s[$l] = $s[$r] = '9';
            $k -= 1;
        } elseif (!isset($changed[$l]) && $k >= 2) {
            $s[$l] = $s[$r] = '9';
            $k -= 2;
        }
    }

    return maximizePalindrome($s, $l + 1, $r - 1, $k, $changed);
}

echo "Masukkan string angka: ";
$s = trim(fgets(STDIN));

echo "Masukkan nilai k: ";
$k = intval(trim(fgets(STDIN)));

echo "Output: " . highestPalindrome($s, $k);

?>