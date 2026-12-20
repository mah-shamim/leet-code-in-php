<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function subArrayRanges(array $nums): int
    {
        $n = count($nums);

        // ── Sum of subarray minimums ─────────────────────────────
        // Stack entries are [value, count], maintaining a strictly
        // increasing sequence of values. `>=` pop ensures the
        // leftmost occurrence of a duplicate is used consistently.
        $minSum = 0;
        $stack = [];
        $running = 0;
        for ($i = 0; $i < $n; $i++) {
            $count = 1;
            while (!empty($stack) && $stack[count($stack) - 1][0] >= $nums[$i]) {
                [$v, $c] = array_pop($stack);
                $running -= $v * $c;
                $count += $c;
            }
            $stack[] = [$nums[$i], $count];
            $running += $nums[$i] * $count;
            $minSum += $running;
        }

        // ── Sum of subarray maximums ─────────────────────────────
        // Mirror image with `<=` pop for strictly decreasing stack.
        $maxSum = 0;
        $stack = [];
        $running = 0;
        for ($i = 0; $i < $n; $i++) {
            $count = 1;
            while (!empty($stack) && $stack[count($stack) - 1][0] <= $nums[$i]) {
                [$v, $c] = array_pop($stack);
                $running -= $v * $c;
                $count += $c;
            }
            $stack[] = [$nums[$i], $count];
            $running += $nums[$i] * $count;
            $maxSum += $running;
        }

        return $maxSum - $minSum;
    }
}