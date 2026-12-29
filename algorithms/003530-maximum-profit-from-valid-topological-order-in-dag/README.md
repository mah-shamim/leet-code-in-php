3530\. Maximum Profit from Valid Topological Order in DAG

**Difficulty:** Hard

**Topics:** `Senior Staff`, `Array`, `Dynamic Programming`, `Bit Manipulation`, `Graph Theory`, `Topological Sort`, `Bitmask`, `Biweekly Contest 155`

You are given a **Directed Acyclic Graph (DAG)** with `n` nodes labeled from `0` to `n - 1`, represented by a 2D array `edges`, where `edges[i] = [uᵢ, vᵢ]` indicates a directed edge from node `uᵢ` to `vᵢ`. Each node has an associated **score** given in an array `score`, where `score[i]` represents the score of node `i`.

You must process the nodes in a **valid topological order**. Each node is assigned a **1-based position** in the processing order.

The **profit** is calculated by summing up the product of each node's score and its position in the ordering.

Return the **maximum** possible profit achievable with an optimal topological order.

A **topological order** of a DAG is a linear ordering of its nodes such that for every directed edge `u → v`, node `u` comes before `v` in the ordering.

**Example 1:**

- **Input:** n = 2, edges = [[0,1]], score = [2,3]
- **Output:** 8
- **Explanation:**

![screenshot-2025-03-11-at-021131](https://assets.leetcode.com/uploads/2025/03/10/screenshot-2025-03-11-at-021131.png)

    - Node 1 depends on node 0, so a valid order is `[0, 1]`.

|Node	|Processing Order	|Score	|Multiplier	|Profit Calculation|
|-----|------------------|-------|-------------|-------------------|
|0	|1st	|2	|1	|2 × 1 = 2|
|1	|2nd	|3	|2	|3 × 2 = 6|

    - The maximum total profit achievable over all valid topological orders is `2 + 6 = 8`.

**Example 2:**

- **Input:** n = 3, edges = [[0,1],[0,2]], score = [1,6,3]
- **Output:** 25
- **Explanation:**

![screenshot-2025-03-11-at-023558](https://assets.leetcode.com/uploads/2025/03/10/screenshot-2025-03-11-at-023558.png)

    - Nodes 1 and 2 depend on node 0, so the most optimal valid order is `[0, 2, 1]`

|Node	|Processing Order	|Score	|Multiplier	|Profit Calculation|
|-----|------------------|-------|-------------|-------------------|
|0	|1st	|1	|1	|1 × 1 = 1|
|2	|2nd	|3	|2	|3 × 2 = 6|
|1	|3rd	|6	|3	|6 × 3 = 18|

    - The maximum total profit achievable over all valid topological orders is `1 + 6 + 18 = 25`.


**Example 3:**

- **Input:** n = 1, edges = [], score = [5]
- **Output:** 5
- **Explanation:** Single node at position 1; profit = `5×1 = 5`.

**Example 4:**

- **Input:** n = 3, edges = [], score = [1,2,3]
- **Output:** 14
- **Explanation:** No constraints; place largest score at largest position → `[1,2,3]`; profit = `1×1 + 2×2 + 3×3 = 14`.

**Example 5:**

- **Input:** n = 3, edges = [[0,1],[1,2]], score = [3,2,1]
- **Output:** 10
- **Explanation:** Forced chain `[0,1,2]`; profit = `3×1 + 2×2 + 1×3 = 10`.

**Example 6:**

- **Input:** n = 4, edges = [[0,1],[1,2],[2,3]], score = [1,1,1,1]
- **Output:** 10
- **Explanation:** Forced chain with equal scores; profit = `1×1 + 1×2 + 1×3 + 1×4 = 10`.

**Example 7:**

- **Input:** n = 4, edges = [], score = [4,3,2,1]
- **Output:** 30
- **Explanation:** No constraints. Sort nodes by ascending score → `[node3(1), node2(2), node1(3), node0(4)]`; profit = `1×1 + 2×2 + 3×3 + 4×4 = 1 + 4 + 9 + 16 = 30`. *(Original table's "20" was incorrect — placing the largest score last maximizes the weighted sum.)*

**Example 8:**

- **Input:** n = 5, edges = [[0,2],[1,2],[2,3],[2,4]], score = [5,4,3,2,1]
- **Output:** 37
- **Explanation:** Nodes `{0,1}` must precede `2`; `{3,4}` must follow `2`. Enumerating the 4 valid orderings:
  - `[0,1,2,3,4]` → `5+8+9+8+5 = 35`
  - `[0,1,2,4,3]` → `5+8+9+4+10 = 36`
  - `[1,0,2,3,4]` → `4+10+9+8+5 = 36`
  - `[1,0,2,4,3]` → `4+10+9+4+10 = 37` ✓
  
  Maximum = `37`. *(Original table's "45" was incorrect.)*

**Example 9:**

- **Input:** n = 22, edges = [], score = [100000, 100000, ..., 100000] (22 times)
- **Output:** 25300000
- **Explanation:** All scores equal, so any order yields the same profit; `10⁵ × (1+2+⋯+22) = 10⁵ × 253 = 25,300,000`.

**Example 10:**

- **Input:** n = 22, edges = [[0,1],[1,2],...,[20,21]] (full chain 0→1→…→21), score = [1,2,3,...,22]
- **Output:** 3795
- **Explanation:** Forced chain; node `i` is at position `i+1` with score `i+1`; profit = `Σ(k²)` for `k = 1..22` = `22×23×45 / 6 = 3795`.


**Constraints:**

- `1 <= n == score.length <= 22`
- `1 <= score[i] <= 10⁵`
- `0 <= edges.length <= n * (n - 1) / 2`
- `edges[i] == [uᵢ, vᵢ]` denotes a directed edge from `uᵢ` to `vᵢ`.
- `0 <= uᵢ, vᵢ < n`
- `uᵢ != vᵢ`
- The input graph is **guaranteed** to be a **DAG**.
- There are no duplicate edges.


**Hint:**

1. Use bitmask dynamic programming.
2. States are `mask` = (bits such that if a bit is set, it means the corresponding node is removed).
3. Try maintaining the `degrees` across function calls.


**Solution:**

**We** solve the "Maximum Profit from Valid Topological Order" problem by combining **bitmask dynamic programming** with **topological ordering constraints**. Each state is represented as a bitmask where bit `i` is set if node `i` has already been processed. For every state, we determine which unprocessed nodes are "available" (all their prerequisites are already in the mask), and transition to the next state by adding one available node, multiplying its score by the next position. This exhaustively explores all valid topological orders while caching optimal results, guaranteeing the maximum total profit in `O(n · 2ⁿ)` time — feasible since `n ≤ 22`.

## Approach

- **Model prerequisites as bitmasks:** For each node `v`, compute `pre[v]` — the bitmask of all nodes that must come before `v` (its direct predecessors via incoming edges).
- **Encode state as a processed-set bitmask:** A bitmask `mask` represents the set of nodes already processed. `mask = 0` is the initial state (nothing processed), and `mask = (1 << n) - 1` is the terminal state (all processed).
- **Check availability via bitwise subset test:** Node `v` is available iff `(pre[v] & mask) == pre[v]` — i.e., all prerequisites of `v` are already inside `mask`.
- **Transition:** From state `mask`, the next node `v` gets position `popcount(mask) + 1` (1-based). The transition value added is `score[v] * position`.
- **DP recurrence:** `dp[nextMask] = max(dp[nextMask], dp[mask] + score[v] * position)` where `nextMask = mask | (1 << v)`.
- **Answer:** `dp[(1 << n) - 1]` — the maximum profit after all nodes are processed.
- **Optimization:** Precompute a 16-bit popcount lookup table to evaluate `popcount(mask)` in `O(1)` instead of per-bit scanning.
- **Termination:** Iterate masks in increasing numeric order — since every transition only *adds* a bit, `nextMask > mask`, so a single forward pass is sufficient.

Let's implement this solution in PHP: **[3530. Maximum Profit from Valid Topological Order in DAG](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003530-maximum-profit-from-valid-topological-order-in-dag/solution.php)**

```php
<?php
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

// Test cases
echo maxProfit(2, [[0,1]], [2,3]) . "\n";                  // Output: 8
echo maxProfit(3, [[0,1],[0,2]], [1,6,3]) . "\n";          // Output: 25
echo maxProfit(1, [], [5]) . "\n";                         // Output: 5
echo maxProfit(3, [], [1,2,3]) . "\n";                     // Output: 14
echo maxProfit(3, [[0,1],[1,2]], [3,2,1]) . "\n";          // Output: 10
echo maxProfit(4, [[0,1],[1,2],[2,3]], [1,1,1,1]) . "\n";  // Output: 10
echo maxProfit(4, [], [4,3,2,1]) . "\n";                   // Output: 30
echo maxProfit(5, [[0,2],[1,2],[2,3],[2,4]], [5,4,3,2,1]) . "\n"; // Output: 37
echo maxProfit(22, [], array_fill(0, 22, 100000)) . "\n";  // Output: 25300000
$chainEdges = [];
for ($i = 0; $i < 21; $i++) $chainEdges[] = [$i, $i + 1];
echo maxProfit(22, $chainEdges, range(1, 22)) . "\n";      // Output: 3795
echo maxProfit(4, [[0,2],[1,2],[2,3]], [10,1,5,2]) . "\n"; // Output: 44
echo maxProfit(2, [], [100000, 100000]) . "\n";            // Output: 300000
?>
```

## Explanation

- **Why bitmask DP works:** The profit depends on the *position* (ordering) of each node, so a state must capture "which nodes have been placed". With `n ≤ 22`, `2²² = 4,194,304` states is manageable.
- **Why availability check is valid:** In a DAG, a node can be placed in a topological order exactly when every predecessor has already been placed. Representing predecessors as a bitmask, this reduces to the subset check `(pre[v] & mask) == pre[v]`.
- **Position derivation:** The number of already-processed nodes is `popcount(mask)`, so the next node receives 1-based position `popcount(mask) + 1`.
- **Optimality via DP principle:** For a fixed `mask`, the profit accumulated so far is independent of *which* ordering produced it; only the maximum matters (a larger accumulated profit strictly dominates a smaller one for all future transitions). Hence storing `dp[mask] = max profit` is sufficient.
- **Correctness by induction:** `dp[mask]` equals the maximum profit over all valid topological prefixes using exactly the nodes in `mask`. Base: `dp[0] = 0`. Step: every valid prefix to `mask | {v}` ends with `v` placed after its predecessors, whose best-profit prefix is captured by the transition — so the max over all valid transitions yields the exact optimum.
- **Handling of unreachable states:** States where `dp[mask]` remains `-∞` (no valid ordering reaches them) are skipped, preventing invalid contributions.
- **Complexity feasibility:** The inner loop iterates over remaining nodes at most `n` times per state; with `n = 22` and `2²²` states, worst-case operations are ~`22 × 4.2M ≈ 92M`, but practical pruning (only iterating set bits, availability checks) brings runtime well within typical limits.
- **Integer safety:** Scores up to `10⁵` and position up to `22`, summed over `22` nodes, yield a maximum of ~`22 × 22 × 10⁵ ≈ 4.8 × 10⁷` — comfortably within 64-bit integers.

## Complexity Analysis

- **Time Complexity**: _**O(n · 2ⁿ)**_ For each of `2ⁿ` masks, iterate over up to `n` unprocessed nodes and check availability in `O(1)`.
- **Space Complexity**: _**O(2ⁿ)**_ `dp` array of size `2ⁿ`; `pre`, `score`, `bitToNode` use `O(n)`; popcount table is `O(2¹⁶)` = 65,536 entries.
- **Preprocessing Complexity**: _**O(n + m + 2¹⁶)**_ Building `pre` masks from `m = |edges|` edges, plus popcount table.
- **Worst-case ops Complexity**: _**~2²² × 22 ≈ 9.2 × 10⁷**_ With bitmask iteration over set bits only, constant factor is small.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**