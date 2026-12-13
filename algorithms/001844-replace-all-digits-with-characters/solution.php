<?php

class Solution {

    /**
     * @param String $s
     * @return String
     */
    function replaceDigits(string $s): string
    {
        $n = strlen($s);

        for ($i = 1; $i < $n; $i += 2) {
            $shift = intval($s[$i]);
            $s[$i] = chr(ord($s[$i - 1]) + $shift);
        }

        return $s;
    }
}