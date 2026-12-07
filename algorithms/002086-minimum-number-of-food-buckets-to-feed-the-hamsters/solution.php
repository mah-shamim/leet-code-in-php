<?php

class Solution {

    /**
     * @param String $hamsters
     * @return Integer
     */
    function minimumBuckets(string $hamsters): int
    {
        $n = strlen($hamsters);
        $s = $hamsters;
        $buckets = 0;

        for ($i = 0; $i < $n; $i++) {
            if ($s[$i] !== 'H') {
                continue;
            }

            // This hamster is already fed by a bucket on its left.
            if ($i > 0 && $s[$i - 1] === 'B') {
                continue;
            }

            // Prefer placing the bucket on the right, because it may also
            // feed the hamster at index i + 2.
            if ($i + 1 < $n && $s[$i + 1] === '.') {
                $s[$i + 1] = 'B';
                $buckets++;
            } elseif ($i > 0 && $s[$i - 1] === '.') {
                // If no right space is available, place it on the left.
                $s[$i - 1] = 'B';
                $buckets++;
            } else {
                // No adjacent empty index exists, so this hamster cannot be fed.
                return -1;
            }
        }

        return $buckets;
    }
}