<?php

class Solution {

    /**
     * @param Integer $n
     * @param Integer $m
     * @param Integer[] $group
     * @param Integer[][] $beforeItems
     * @return Integer[]
     */
    function sortItems(int $n, int $m, array $group, array $beforeItems): array
    {
        // Give each ungrouped item its own unique group.
        for ($i = 0; $i < $n; $i++) {
            if ($group[$i] === -1) {
                $group[$i] = $m++;
            }
        }

        $itemGraph = array_fill(0, $n, []);
        $groupGraph = array_fill(0, $m, []);

        $itemIndeg = array_fill(0, $n, 0);
        $groupIndeg = array_fill(0, $m, 0);

        for ($i = 0; $i < $n; $i++) {
            foreach ($beforeItems[$i] as $before) {
                // Item dependency: before -> i
                $itemGraph[$before][] = $i;
                $itemIndeg[$i]++;

                $beforeGroup = $group[$before];
                $currentGroup = $group[$i];

                // Group dependency only if items belong to different groups.
                if ($beforeGroup !== $currentGroup) {
                    $groupGraph[$beforeGroup][] = $currentGroup;
                    $groupIndeg[$currentGroup]++;
                }
            }
        }

        $groupOrder = $this->topoSort($m, $groupGraph, $groupIndeg);
        if (count($groupOrder) !== $m) {
            return [];
        }

        $itemOrder = $this->topoSort($n, $itemGraph, $itemIndeg);
        if (count($itemOrder) !== $n) {
            return [];
        }

        // Bucket items by group, preserving item topological order.
        $buckets = array_fill(0, $m, []);
        foreach ($itemOrder as $item) {
            $buckets[$group[$item]][] = $item;
        }

        $result = [];

        // Append each group's items in group topological order.
        foreach ($groupOrder as $g) {
            foreach ($buckets[$g] as $item) {
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * @param int $nodes
     * @param array $graph
     * @param array $indeg
     * @return array
     */
    private function topoSort(int $nodes, array $graph, array $indeg): array {
        $queue = [];

        for ($i = 0; $i < $nodes; $i++) {
            if ($indeg[$i] === 0) {
                $queue[] = $i;
            }
        }

        $order = [];

        for ($head = 0; $head < count($queue); $head++) {
            $u = $queue[$head];
            $order[] = $u;

            foreach ($graph[$u] as $v) {
                $indeg[$v]--;

                if ($indeg[$v] === 0) {
                    $queue[] = $v;
                }
            }
        }

        return $order;
    }
}