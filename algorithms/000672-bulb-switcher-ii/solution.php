<?php

class Solution {

    /**
     * @param Integer $n
     * @param Integer $presses
     * @return Integer
     */
    function flipLights(int $n, int $presses): int
    {
        if ($presses === 0) {
            return 1;
        }

        if ($n === 1) {
            return 2;
        }

        if ($n === 2) {
            return $presses === 1 ? 3 : 4;
        }

        // n >= 3
        if ($presses === 1) {
            return 4;
        }

        if ($presses === 2) {
            return 7;
        }

        return 8;
    }
}