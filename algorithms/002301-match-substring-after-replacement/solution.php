<?php

class Solution {

    /**
     * @param String $s
     * @param String $sub
     * @param String[][] $mappings
     * @return Boolean
     */
    function matchReplacement(string $s, string $sub, array $mappings): bool
    {
        $n = strlen($s);
        $m = strlen($sub);

        if ($m > $n) {
            return false;
        }

        // allowed[oldCharCode][newCharCode] = true
        $allowed = [];

        foreach ($mappings as $mapping) {
            $old = ord($mapping[0]);
            $new = ord($mapping[1]);
            $allowed[$old][$new] = true;
        }

        // Try every substring of $s with the same length as $sub
        for ($start = 0; $start <= $n - $m; $start++) {
            $possible = true;

            for ($i = 0; $i < $m; $i++) {
                $sChar = ord($s[$start + $i]);
                $subChar = ord($sub[$i]);

                // No replacement needed
                if ($sChar === $subChar) {
                    continue;
                }

                // Check if subChar can be replaced directly by sChar
                if (!isset($allowed[$subChar][$sChar])) {
                    $possible = false;
                    break;
                }
            }

            if ($possible) {
                return true;
            }
        }

        return false;
    }
}