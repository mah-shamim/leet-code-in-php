<?php

class Solution {

    /**
     * @param String $s
     * @return Integer
     */
    function appealSum(string $s): int
    {
        $last = array_fill(0, 26, -1);
        $runningAppeal = 0;
        $totalAppeal = 0;

        $n = strlen($s);

        for ($i = 0; $i < $n; $i++) {
            $idx = ord($s[$i]) - ord('a');

            // The contribution of this character changes from
            // ($last[$idx] + 1) to ($i + 1).
            $runningAppeal += $i - $last[$idx];
            $last[$idx] = $i;

            $totalAppeal += $runningAppeal;
        }

        return $totalAppeal;
    }
}