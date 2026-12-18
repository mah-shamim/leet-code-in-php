<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @param Integer[] $cost
     * @param Integer $k
     * @return Integer
     */
    function minimumCost(array $nums, array $cost, int $k): int
    {
        $n = count($nums);

        $prefN = [];
        $prefC = [];

        $sumN = 0;
        $sumC = 0;

        for ($i = 0; $i < $n; $i++) {
            $sumN += $nums[$i];
            $sumC += $cost[$i];

            $prefN[$i] = $sumN;
            $prefC[$i] = $sumC;
        }

        $totalCost = $prefC[$n - 1];

        // dp[r] = minimum variable cost for partitioning prefix [0..r],
        // excluding the cut penalty at boundary r.
        $dp = array_fill(0, $n, 0);

        for ($r = 0; $r < $n; $r++) {
            // Previous boundary p = -1 means the first subarray starts at 0.
            $best = 0;

            for ($p = 0; $p < $r; $p++) {
                // If p is an internal cut, all following subarrays have their
                // order index increased by 1, adding k * suffixCost[p + 1].
                $cutPenalty = $k * ($totalCost - $prefC[$p]);

                $value = $dp[$p]
                    + $cutPenalty
                    - $prefN[$r] * $prefC[$p];

                if ($value < $best) {
                    $best = $value;
                }
            }

            $dp[$r] = $prefN[$r] * $prefC[$r] + $best;
        }

        return $k * $totalCost + $dp[$n - 1];
    }
}