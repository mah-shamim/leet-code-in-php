<?php

class Solution {

    /**
     * @param String $s
     * @param Integer[][] $pairs
     * @return String
     */
    function smallestStringWithSwaps(string $s, array $pairs): string
    {
        $n = strlen($s);

        $this->parent = range(0, $n - 1);
        $this->rank = array_fill(0, $n, 0);

        foreach ($pairs as $pair) {
            $this->union($pair[0], $pair[1]);
        }

        $groups = [];

        for ($i = 0; $i < $n; $i++) {
            $root = $this->find($i);
            $groups[$root]['indices'][] = $i;
            $groups[$root]['chars'][] = $s[$i];
        }

        $answer = array_fill(0, $n, '');

        foreach ($groups as $group) {
            $indices = $group['indices']; // Already in increasing order
            $chars = $group['chars'];

            sort($chars, SORT_STRING);

            $count = count($indices);
            for ($i = 0; $i < $count; $i++) {
                $answer[$indices[$i]] = $chars[$i];
            }
        }

        return implode('', $answer);
    }

    /**
     * @param int $x
     * @return int
     */
    private function find(int $x): int {
        if ($this->parent[$x] !== $x) {
            $this->parent[$x] = $this->find($this->parent[$x]);
        }

        return $this->parent[$x];
    }

    /**
     * @param int $a
     * @param int $b
     * @return void
     */
    private function union(int $a, int $b): void {
        $rootA = $this->find($a);
        $rootB = $this->find($b);

        if ($rootA === $rootB) {
            return;
        }

        if ($this->rank[$rootA] < $this->rank[$rootB]) {
            [$rootA, $rootB] = [$rootB, $rootA];
        }

        $this->parent[$rootB] = $rootA;

        if ($this->rank[$rootA] === $this->rank[$rootB]) {
            $this->rank[$rootA]++;
        }
    }
}