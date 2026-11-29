<?php

class Solution {

    /**
     * @param Integer $n
     * @param Integer[][] $restrictions
     * @param Integer[][] $requests
     * @return Boolean[]
     */
    function friendRequests(int $n, array $restrictions, array $requests): array
    {
        $parent = range(0, $n - 1);
        $rank   = array_fill(0, $n, 0);

        $find = function (int $x) use (&$parent, &$find): int {
            if ($parent[$x] !== $x) {
                $parent[$x] = $find($parent[$x]);
            }
            return $parent[$x];
        };

        $union = function (int $x, int $y) use (&$parent, &$rank, $find): void {
            $rx = $find($x);
            $ry = $find($y);
            if ($rx === $ry) return;

            if ($rank[$rx] < $rank[$ry]) {
                $parent[$rx] = $ry;
            } elseif ($rank[$rx] > $rank[$ry]) {
                $parent[$ry] = $rx;
            } else {
                $parent[$ry] = $rx;
                $rank[$rx]++;
            }
        };

        $result = [];

        foreach ($requests as [$u, $v]) {
            $ru = $find($u);
            $rv = $find($v);

            // Already in the same friend group.
            if ($ru === $rv) {
                $result[] = true;
                continue;
            }

            // Reject if merging $ru and $rv would put two restricted people
            // into the same component.
            $canMerge = true;
            foreach ($restrictions as [$x, $y]) {
                $rx = $find($x);
                $ry = $find($y);

                if (($rx === $ru && $ry === $rv) || ($rx === $rv && $ry === $ru)) {
                    $canMerge = false;
                    break;
                }
            }

            if ($canMerge) {
                $union($u, $v);
                $result[] = true;
            } else {
                $result[] = false;
            }
        }

        return $result;
    }
}