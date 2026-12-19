<?php

class Solution {

    /**
     * @param String $s
     * @param String[] $words
     * @return Boolean
     */
    function isPrefixString(string $s, array $words): bool
    {
        $n = strlen($s);
        $i = 0;

        foreach ($words as $word) {
            $len = strlen($word);

            for ($j = 0; $j < $len; $j++) {
                if ($i >= $n || $s[$i] !== $word[$j]) {
                    return false;
                }
                $i++;
            }

            // s is fully matched at a word boundary, so it is a prefix string.
            if ($i === $n) {
                return true;
            }
        }

        return false;
    }
}