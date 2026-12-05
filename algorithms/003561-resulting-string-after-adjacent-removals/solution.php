<?php

class Solution {

    /**
     * @param String $s
     * @return String
     */
    function resultingString(string $s): string
    {
        $stack = [];
        $len = strlen($s);

        for ($i = 0; $i < $len; $i++) {
            $ch = $s[$i];
            $size = count($stack);

            if ($size > 0) {
                $top = $stack[$size - 1];
                $diff = abs(ord($top) - ord($ch));

                // Consecutive in alphabet, including circular 'a' and 'z'
                if ($diff === 1 || $diff === 25) {
                    array_pop($stack);
                    continue;
                }
            }

            $stack[] = $ch;
        }

        return implode('', $stack);
    }
}