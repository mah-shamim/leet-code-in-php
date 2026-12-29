<?php

class Solution {

    /**
     * @param Integer $n
     * @param Integer[][] $edges
     * @param Integer[] $score
     * @return Integer
     */
    function maxProfit(int $n, array $edges, array $score): int
    {
        // pre[v] = bitmask of all nodes that must appear before v
        $pre = array_fill(0, $n, 0);
        foreach ($edges as [$u, $v]) {
            $pre[$v] |= (1 << $u);
        }

        $total = 1 << $n;
        $full = $total - 1;
        $NEG = -1_000_000_000_000_000_000;

        // dp[mask] = maximum profit after processing nodes in mask
        $dp = array_fill(0, $total, $NEG);
        $dp[0] = 0;

        // 16-bit popcount table for fast popcount(mask)
        $pc = array_fill(0, 65536, 0);
        for ($i = 1; $i < 65536; $i++) {
            $pc[$i] = $pc[$i >> 1] + ($i & 1);
        }

        // Map a single-bit mask to its node index
        $bitToNode = [];
        for ($v = 0; $v < $n; $v++) {
            $bitToNode[1 << $v] = $v;
        }

        for ($mask = 0; $mask < $total; $mask++) {
            $cur = $dp[$mask];
            if ($cur === $NEG) {
                continue;
            }

            $processed = $pc[$mask & 65535] + $pc[($mask >> 16) & 65535];
            $position = $processed + 1;

            // Nodes not yet processed
            $remaining = $full ^ $mask;

            while ($remaining) {
                $bit = $remaining & -$remaining; // lowest set bit
                $remaining ^= $bit;

                $v = $bitToNode[$bit];

                // v is available iff all its prerequisites are already processed
                if (($pre[$v] & $mask) === $pre[$v]) {
                    $nextMask = $mask | $bit;
                    $candidate = $cur + $score[$v] * $position;

                    if ($candidate > $dp[$nextMask]) {
                        $dp[$nextMask] = $candidate;
                    }
                }
            }
        }

        return $dp[$full];
    }
}