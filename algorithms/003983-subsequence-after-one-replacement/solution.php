<?php

class Solution {

    /**
     * @param String $s
     * @param String $t
     * @return Boolean
     */
    function canMakeSubsequence(string $s, string $t): bool
    {
        $n = strlen($s);
        $m = strlen($t);

        // The length cannot change after replacement.
        if ($n > $m) {
            return false;
        }

        $INF = $m + 1;

        // pre[i] = earliest position in t where s[0..i-1] can end
        $pre = array_fill(0, $n + 1, $INF);
        $pre[0] = -1;

        for ($i = 0; $i < $n; $i++) {
            if ($pre[$i] === $INF) {
                break;
            }

            $pos = $pre[$i] + 1;
            while ($pos < $m && $t[$pos] !== $s[$i]) {
                $pos++;
            }

            if ($pos >= $m) {
                break;
            }

            $pre[$i + 1] = $pos;
        }

        // suf[i] = latest position in t where s[i..n-1] can start
        $suf = array_fill(0, $n + 1, -1);
        $suf[$n] = $m;

        for ($i = $n - 1; $i >= 0; $i--) {
            if ($suf[$i + 1] === -1) {
                break;
            }

            $pos = $suf[$i + 1] - 1;
            while ($pos >= 0 && $t[$pos] !== $s[$i]) {
                $pos--;
            }

            if ($pos < 0) {
                break;
            }

            $suf[$i] = $pos;
        }

        for ($i = 0; $i < $n; $i++) {
            if ($pre[$i] === $INF || $suf[$i + 1] === -1) {
                continue;
            }

            // We need one free position p in t such that:
            // pre[i] < p < suf[i + 1]
            if ($pre[$i] + 1 < $suf[$i + 1]) {
                return true;
            }
        }

        return false;
    }
}