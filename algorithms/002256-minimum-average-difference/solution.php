<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function minimumAverageDifference(array $nums): int
    {
        $n = count($nums);
        $total = 0;
        foreach ($nums as $v) {
            $total += $v;
        }

        $prefix = 0;
        $minDiff = PHP_INT_MAX;
        $minIndex = 0;

        for ($i = 0; $i < $n; $i++) {
            $prefix += $nums[$i];
            $leftAvg = intdiv($prefix, $i + 1);

            $rightLen = $n - $i - 1;
            $rightAvg = $rightLen > 0 ? intdiv($total - $prefix, $rightLen) : 0;

            $diff = abs($leftAvg - $rightAvg);

            if ($diff < $minDiff) {
                $minDiff = $diff;
                $minIndex = $i;
            }
        }

        return $minIndex;
    }
}