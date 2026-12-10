<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @param Integer[][] $operations
     * @return Integer[]
     */
    function arrayChange(array $nums, array $operations): array
    {
        $pos = [];

        // Store the index of each number in nums.
        foreach ($nums as $i => $num) {
            $pos[$num] = $i;
        }

        foreach ($operations as [$old, $new]) {
            $index = $pos[$old];

            // Replace old value with new value.
            $nums[$index] = $new;

            // Update the position map.
            unset($pos[$old]);
            $pos[$new] = $index;
        }

        return $nums;
    }
}