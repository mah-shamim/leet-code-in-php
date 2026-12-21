<?php

class Solution {

    /**
     * @param String $s1
     * @param String $s2
     * @return Boolean
     */
    function possiblyEquals(string $s1, string $s2): bool
    {
        $n = strlen($s1);
        $m = strlen($s2);

        // Precompute all possible ways to take a digit token starting at each index.
        // A run of digits can be split, e.g. "123" -> 1+2+3, 1+23, 12+3, 123.
        $opts1 = [];
        for ($i = 0; $i < $n; $i++) {
            $c = $s1[$i];
            if ($c >= '0' && $c <= '9') {
                $opts1[$i] = [];
                $num = 0;
                for ($k = 0; $k < 3 && $i + $k < $n; $k++) {
                    $d = $s1[$i + $k];
                    if ($d < '0' || $d > '9') {
                        break;
                    }
                    $num = $num * 10 + (int)$d;
                    $opts1[$i][] = [$i + $k + 1, $num];
                }
            }
        }

        $opts2 = [];
        for ($i = 0; $i < $m; $i++) {
            $c = $s2[$i];
            if ($c >= '0' && $c <= '9') {
                $opts2[$i] = [];
                $num = 0;
                for ($k = 0; $k < 3 && $i + $k < $m; $k++) {
                    $d = $s2[$i + $k];
                    if ($d < '0' || $d > '9') {
                        break;
                    }
                    $num = $num * 10 + (int)$d;
                    $opts2[$i][] = [$i + $k + 1, $num];
                }
            }
        }

        $memo = [];

        /**
         * diff > 0: s1 has diff unmatched wildcard characters remaining.
         * diff < 0: s2 has -diff unmatched wildcard characters remaining.
         * diff == 0: both encoded strings are aligned.
         */
        $dfs = function (int $i, int $j, int $diff) use (
            &$dfs, &$memo, $s1, $s2, $n, $m, $opts1, $opts2
        ): bool {
            if ($i === $n && $j === $m) {
                return $diff === 0;
            }

            $key = $i . ':' . $j . ':' . $diff;
            if (isset($memo[$key])) {
                return $memo[$key];
            }

            if ($diff > 0) {
                // s1 has pending wildcards; consume tokens from s2.
                if ($j === $m) {
                    return $memo[$key] = false;
                }

                $c = $s2[$j];
                if ($c >= '0' && $c <= '9') {
                    foreach ($opts2[$j] as [$nj, $num]) {
                        if ($dfs($i, $nj, $diff - $num)) {
                            return $memo[$key] = true;
                        }
                    }
                    return $memo[$key] = false;
                }

                // A literal character from s2 is matched by s1's wildcard.
                return $memo[$key] = $dfs($i, $j + 1, $diff - 1);
            }

            if ($diff < 0) {
                // s2 has pending wildcards; consume tokens from s1.
                if ($i === $n) {
                    return $memo[$key] = false;
                }

                $c = $s1[$i];
                if ($c >= '0' && $c <= '9') {
                    foreach ($opts1[$i] as [$ni, $num]) {
                        if ($dfs($ni, $j, $diff + $num)) {
                            return $memo[$key] = true;
                        }
                    }
                    return $memo[$key] = false;
                }

                // A literal character from s1 is matched by s2's wildcard.
                return $memo[$key] = $dfs($i + 1, $j, $diff + 1);
            }

            // diff == 0
            if ($i === $n || $j === $m) {
                return $memo[$key] = false;
            }

            $c1 = $s1[$i];
            if ($c1 >= '0' && $c1 <= '9') {
                foreach ($opts1[$i] as [$ni, $num]) {
                    if ($dfs($ni, $j, $diff + $num)) {
                        return $memo[$key] = true;
                    }
                }
                return $memo[$key] = false;
            }

            $c2 = $s2[$j];
            if ($c2 >= '0' && $c2 <= '9') {
                foreach ($opts2[$j] as [$nj, $num]) {
                    if ($dfs($i, $nj, $diff - $num)) {
                        return $memo[$key] = true;
                    }
                }
                return $memo[$key] = false;
            }

            // Both are literal characters; they must match.
            if ($c1 !== $c2) {
                return $memo[$key] = false;
            }

            return $memo[$key] = $dfs($i + 1, $j + 1, 0);
        };

        return $dfs(0, 0, 0);
    }
}