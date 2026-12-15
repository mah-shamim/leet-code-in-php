<?php

class Solution {

    /**
     * @param Integer[][] $land
     * @return Integer[][]
     */
    function findFarmland(array $land): array
    {
        $m = count($land);
        $n = count($land[0]);
        $result = [];

        for ($r = 0; $r < $m; $r++) {
            for ($c = 0; $c < $n; $c++) {
                // Skip forest cells and already processed farmland.
                if ($land[$r][$c] === 0) {
                    continue;
                }

                // This is the top-left corner of a new farmland group.
                // Find the bottom row of the rectangle.
                $r2 = $r;
                while ($r2 + 1 < $m && $land[$r2 + 1][$c] === 1) {
                    $r2++;
                }

                // Find the rightmost column of the rectangle.
                $c2 = $c;
                while ($c2 + 1 < $n && $land[$r][$c2 + 1] === 1) {
                    $c2++;
                }

                $result[] = [$r, $c, $r2, $c2];

                // Mark the whole group as processed.
                for ($i = $r; $i <= $r2; $i++) {
                    for ($j = $c; $j <= $c2; $j++) {
                        $land[$i][$j] = 0;
                    }
                }
            }
        }

        return $result;
    }
}