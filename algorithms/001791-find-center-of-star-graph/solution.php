<?php

class Solution {

    /**
     * @param Integer[][] $edges
     * @return Integer
     */
    function findCenter(array $edges): int
    {
        // The center must be common to the first two edges.
        $a = $edges[0][0];
        $b = $edges[0][1];

        if ($a === $edges[1][0] || $a === $edges[1][1]) {
            return $a;
        }

        return $b;
    }
}