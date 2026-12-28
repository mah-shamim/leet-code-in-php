<?php

class Solution {

    /**
     * @param Integer[] $lights
     * @return Integer
     */
    function minLights(array $lights): int
    {
        $n = count($lights);

        // Difference array to mark positions illuminated by existing bulbs.
        $diff = array_fill(0, $n + 1, 0);

        foreach ($lights as $i => $v) {
            if ($v > 0) {
                $left = max(0, $i - $v);
                $right = min($n - 1, $i + $v);

                $diff[$left]++;
                $diff[$right + 1]--;
            }
        }

        // Compute visible positions using prefix sums.
        $visible = array_fill(0, $n, false);
        $active = 0;

        for ($i = 0; $i < $n; $i++) {
            $active += $diff[$i];
            $visible[$i] = ($active > 0);
        }

        // Greedy scan from left to right.
        $answer = 0;

        for ($i = 0; $i < $n; ) {
            if ($visible[$i]) {
                $i++;
                continue;
            }

            // Position $i is invisible, so we must place a bulb.
            // Place it as far right as possible while still covering $i.
            // A new bulb covers [j - 1, j + 1], so the best j is i + 1.
            $answer++;

            // If placed at i + 1, it covers i, i + 1, and i + 2.
            // Clamp to the end of the road.
            $lastCovered = min($n - 1, $i + 2);
            $i = $lastCovered + 1;
        }

        return $answer;
    }
}