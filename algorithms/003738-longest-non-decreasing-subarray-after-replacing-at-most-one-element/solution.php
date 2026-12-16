<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function longestSubarray(array $nums): int
    {
        $n = count($nums);
        if ($n === 0) {
            return 0;
        }

        // pref[i] = longest non-decreasing subarray ending at i
        $pref = array_fill(0, $n, 1);
        for ($i = 1; $i < $n; $i++) {
            if ($nums[$i] >= $nums[$i - 1]) {
                $pref[$i] = $pref[$i - 1] + 1;
            }
        }

        // suff[i] = longest non-decreasing subarray starting at i
        $suff = array_fill(0, $n, 1);
        for ($i = $n - 2; $i >= 0; $i--) {
            if ($nums[$i] <= $nums[$i + 1]) {
                $suff[$i] = $suff[$i + 1] + 1;
            }
        }

        $answer = 1;

        // Case where no replacement is needed.
        for ($i = 0; $i < $n; $i++) {
            $answer = max($answer, $pref[$i], $suff[$i]);
        }

        // Try replacing nums[i].
        for ($i = 0; $i < $n; $i++) {
            $left = $i > 0 ? $pref[$i - 1] : 0;
            $right = $i + 1 < $n ? $suff[$i + 1] : 0;

            // Use the replaced element with only the left or only the right part.
            $answer = max($answer, max($left, $right) + 1);

            // Use both sides by choosing a value between nums[i - 1] and nums[i + 1].
            if ($left > 0 && $right > 0 && $nums[$i - 1] <= $nums[$i + 1]) {
                $answer = max($answer, $left + 1 + $right);
            }
        }

        return $answer;
    }
}