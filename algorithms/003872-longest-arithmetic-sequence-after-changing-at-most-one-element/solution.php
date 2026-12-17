<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function longestArithmetic(array $nums): int
    {
        $n = count($nums);

        // L[i] = longest arithmetic subarray ending at i
        // R[i] = longest arithmetic subarray starting at i
        $L = array_fill(0, $n, 1);
        $R = array_fill(0, $n, 1);

        if ($n >= 2) {
            $L[1] = 2;
            for ($i = 2; $i < $n; $i++) {
                if ($nums[$i] - $nums[$i - 1] === $nums[$i - 1] - $nums[$i - 2]) {
                    $L[$i] = $L[$i - 1] + 1;
                } else {
                    $L[$i] = 2;
                }
            }

            $R[$n - 2] = 2;
            for ($i = $n - 3; $i >= 0; $i--) {
                if ($nums[$i + 1] - $nums[$i] === $nums[$i + 2] - $nums[$i + 1]) {
                    $R[$i] = $R[$i + 1] + 1;
                } else {
                    $R[$i] = 2;
                }
            }
        }

        // No replacement needed.
        $ans = max($L);

        // Try replacing nums[$i].
        for ($i = 0; $i < $n; $i++) {
            // Extend only to the left.
            if ($i > 0) {
                $ans = max($ans, $L[$i - 1] + 1);
            }

            // Extend only to the right.
            if ($i + 1 < $n) {
                $ans = max($ans, 1 + $R[$i + 1]);
            }

            // Extend to both sides.
            if ($i > 0 && $i + 1 < $n) {
                $diff = $nums[$i + 1] - $nums[$i - 1];

                // Replacement must be an integer, so diff must be even.
                if ($diff % 2 === 0) {
                    $d = intdiv($diff, 2);

                    $leftLen = 1;
                    if ($i >= 2 && $nums[$i - 1] - $nums[$i - 2] === $d) {
                        $leftLen = $L[$i - 1];
                    }

                    $rightLen = 1;
                    if ($i + 2 < $n && $nums[$i + 2] - $nums[$i + 1] === $d) {
                        $rightLen = $R[$i + 1];
                    }

                    $ans = max($ans, $leftLen + 1 + $rightLen);
                }
            }
        }

        return $ans;
    }
}