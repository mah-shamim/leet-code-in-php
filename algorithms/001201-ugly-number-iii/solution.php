<?php

class Solution {

    /**
     * @param Integer $n
     * @param Integer $a
     * @param Integer $b
     * @param Integer $c
     * @return Integer
     */
    function nthUglyNumber(int $n, int $a, int $b, int $c): int
    {
        // Inline GCD via Euclidean algorithm
        $gcd = function (int $x, int $y): int {
            while ($y !== 0) {
                [$x, $y] = [$y, $x % $y];
            }
            return $x;
        };

        // Inline LCM
        $lcm = fn(int $x, int $y): int => intdiv($x, $gcd($x, $y)) * $y;

        $ab  = $lcm($a, $b);
        $ac  = $lcm($a, $c);
        $bc  = $lcm($b, $c);
        $abc = $lcm($ab, $c);

        $low  = 1;
        $high = 2_000_000_000;

        while ($low < $high) {
            $mid = intdiv($low + $high, 2);

            $count = intdiv($mid, $a)
                + intdiv($mid, $b)
                + intdiv($mid, $c)
                - intdiv($mid, $ab)
                - intdiv($mid, $ac)
                - intdiv($mid, $bc)
                + intdiv($mid, $abc);

            if ($count >= $n) {
                $high = $mid;
            } else {
                $low = $mid + 1;
            }
        }

        return $low;
    }
}