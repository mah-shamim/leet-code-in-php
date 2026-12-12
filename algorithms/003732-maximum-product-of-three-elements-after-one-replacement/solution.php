<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function maxProduct(array $nums): int
    {
        $max1 = 0;
        $max2 = 0;

        foreach ($nums as $num) {
            $abs = abs($num);

            if ($abs >= $max1) {
                $max2 = $max1;
                $max1 = $abs;
            } elseif ($abs > $max2) {
                $max2 = $abs;
            }
        }

        return 100000 * $max1 * $max2;
    }
}