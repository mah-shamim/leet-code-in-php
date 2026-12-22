<?php

class Solution {

    /**
     * @param String $s
     * @param Integer $k
     * @return Integer
     */
    function minDeletion(string $s, int $k): int
    {
        // Count frequency of each distinct character.
        $counts = array_values(count_chars($s, 1));

        $distinct = count($counts);
        $toRemove = $distinct - $k;

        if ($toRemove <= 0) {
            return 0;
        }

        // Remove the least frequent characters first.
        sort($counts);

        $deletions = 0;
        for ($i = 0; $i < $toRemove; $i++) {
            $deletions += $counts[$i];
        }

        return $deletions;
    }
}