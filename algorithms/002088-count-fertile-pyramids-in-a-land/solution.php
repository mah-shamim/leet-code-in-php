<?php

class Solution {

    /**
     * @param Integer[][] $grid
     * @return Integer
     */
    function countPyramids(array $grid): int
    {
        // Normal pyramids: apex at the top, expanding downward.
        $pyramids = $this->countDownward($grid);

        // Inverse pyramids become normal pyramids if we reverse the rows.
        $inverse = $this->countDownward(array_reverse($grid));

        return $pyramids + $inverse;
    }

    /**
     * Counts pyramids whose apex is at the top and which expand downward.
     *
     * dp[j] = maximum height of a pyramid with apex at current row, column j.
     * For height > 1, the three cells directly below at j-1, j, j+1 must
     * all be apexes of pyramids of height at least height - 1.
     *
     * @param Integer[][] $grid
     * @return Integer
     */
    private function countDownward(array $grid): int
    {
        $m = count($grid);
        $n = count($grid[0]);

        // DP values for the row below the current row.
        $next = array_fill(0, $n, 0);
        $answer = 0;

        for ($i = $m - 1; $i >= 0; $i--) {
            $current = array_fill(0, $n, 0);

            for ($j = 0; $j < $n; $j++) {
                if ($grid[$i][$j] === 0) {
                    continue;
                }

                $left  = ($j > 0) ? $next[$j - 1] : 0;
                $mid   = $next[$j];
                $right = ($j + 1 < $n) ? $next[$j + 1] : 0;

                $current[$j] = 1 + min($left, $mid, $right);

                // Heights 2...current[$j] are valid pyramids.
                $answer += $current[$j] - 1;
            }

            $next = $current;
        }

        return $answer;
    }
}