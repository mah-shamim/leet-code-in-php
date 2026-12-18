3500\. Minimum Cost to Divide Array Into Subarrays

**Difficulty:** Hard

**Topics:** `Senior Staff`, `Array`, `Dynamic Programming`, `Prefix Sum`, `Li Chao Tree`, `Biweekly Contest 153`

You are given two integer arrays, `nums` and `cost`, of the same size, and an integer `k`.

You can divide `nums` into **subarrays[^1]**. The cost of the `iᵗʰ` subarray consisting of elements `nums[l..r]` is:

- `(nums[0] + nums[1] + ... + nums[r] + k * i) * (cost[l] + cost[l + 1] + ... + cost[r]).`

**Note** that `i` represents the order of the subarray: 1 for the first subarray, 2 for the second, and so on.

Return _the **minimum** total cost possible from any valid division_.

[^1]: **Subarray:** A `subarray` is a contiguous `non-empty` sequence of elements within an array.

**Example 1:**

- **Input:** nums = [3,1,4], cost = [4,6,6], k = 1
- **Output:** 110
- **Explanation:**  
    - The minimum total cost possible can be achieved by dividing `nums` into subarrays `[3, 1]` and `[4]`.
    - The cost of the first subarray `[3,1]` is `(3 + 1 + 1 * 1) * (4 + 6) = 50`.
    - The cost of the second subarray `[4]` is `(3 + 1 + 4 + 1 * 2) * 6 = 60`.


**Example 2:**

- **Input:** nums = [4,8,5,1,14,2,2,12,1], cost = [7,2,8,4,2,2,1,1,2], k = 7
- **Output:** 985
- **Explanation:**  
    - The minimum total cost possible can be achieved by dividing `nums` into subarrays `[4, 8, 5, 1]`, `[14, 2, 2]`, and `[12, 1]`.
    - The cost of the first subarray `[4, 8, 5, 1]` is `(4 + 8 + 5 + 1 + 7 * 1) * (7 + 2 + 8 + 4) = 525`.
    - The cost of the second subarray `[14, 2, 2]` is `(4 + 8 + 5 + 1 + 14 + 2 + 2 + 7 * 2) * (2 + 2 + 1) = 250`.
    - The cost of the third subarray `[12, 1]` is `(4 + 8 + 5 + 1 + 14 + 2 + 2 + 12 + 1 + 7 * 3) * (1 + 2) =210`


**Example 3:**

- **Input:** nums = [5], cost = [7], k = 3
- **Output:** 56


**Example 4:**

- **Input:** nums = [1,1], cost = [1,1], k = 1
- **Output:** 6


**Example 5:**

- **Input:** nums = [2,3], cost = [4,5], k = 2
- **Output:** 61


**Example 6:**

- **Input:** nums = [1,1,1], cost = [1,1,1], k = 1
- **Output:** 11


**Constraints:**

- `1 <= nums.length <= 1000`
- `cost.length == nums.length`
- `1 <= nums[i], cost[i] <= 1000`
- `1 <= k <= 1000`


**Hint:**

1. `dp[i]` is the minimum cost to split the array suffix starting at `i`.
2. Observe that no matter how many subarrays we have, if we have the first subarray on the left, the total cost of the previous subarrays increases by `k * total_cost_of_the_subarray`. This is because when we increase `i` to `(i + 1)`, the cost increase is just the suffix sum of the cost array.


**Similar Questions:**

1. [2547. Minimum Cost to Split an Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002547-minimum-cost-to-split-an-array)


**Solution:**

We use prefix sums plus an `O(n²)` dynamic programming formulation. The order-dependent `k * i` term is transformed into a base `k * totalCost` plus a cut penalty `k * suffixCost` for every internal partition boundary. The provided PHP implementation follows this recurrence and runs efficiently for `n <= 1000`.

## Approach

- Build prefix sums `prefN[i] = sum(nums[0..i])` and `prefC[i] = sum(cost[0..i])`.
- Let `totalCost = prefC[n-1]`.
- Account for the order term by starting with `k * totalCost`, representing all subarrays having order `1`.
- Every internal cut after position `p` increases the order of all later subarrays by `1`, adding `k * (totalCost - prefC[p])`.
- Define `dp[r]` as the minimum variable cost for partitioning prefix `[0..r]`, excluding cut penalties.
- For a subarray ending at `r` after previous boundary `p`, its variable contribution is `prefN[r] * (prefC[r] - prefC[p])`.
- Use recurrence:
  - `dp[r] = prefN[r] * prefC[r] + min(0, min over p < r of dp[p] + k*(totalCost - prefC[p]) - prefN[r]*prefC[p])`
- Return `k * totalCost + dp[n-1]`.
- The `p = -1` case is represented by the initial `best = 0`, meaning the first subarray starts at index `0`.
- `O(n²)` is sufficient because `n <= 1000`; no Li Chao Tree is required.

Let's implement this solution in PHP: **[3500. Minimum Cost to Divide Array Into Subarrays](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003500-minimum-cost-to-divide-array-into-subarrays/solution.php)**

```php
<?php
/**
 * @param Integer[] $nums
 * @param Integer[] $cost
 * @param Integer $k
 * @return Integer
 */
function minimumCost(array $nums, array $cost, int $k): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo minimumCost([3,1,4], [4,6,6], 1) .  "\n";                                  // Output: 110
echo minimumCost([4,8,5,1,14,2,2,12,1], [7,2,8,4,2,2,1,1,2], 7) .  "\n";        // Output: 985
echo minimumCost([5], [7], 3) .  "\n";                                          // Output: 56
echo minimumCost([1,1], [1,1], 1) .  "\n";                                      // Output: 6
echo minimumCost([2,3], [4,5], 2) .  "\n";                                      // Output: 61
echo minimumCost([1,1,1], [1,1,1], 1) .  "\n";                                  // Output: 11
?>
```

## Explanation

- For each endpoint `r`, try every possible previous cut position `p`.
- If `p = -1`, the current subarray starts at `0`, so its variable cost is `prefN[r] * prefC[r]`.
- If `p >= 0`, the current subarray starts at `p + 1`, so its variable cost is `prefN[r] * (prefC[r] - prefC[p])`.
- Cutting after `p` shifts every later subarray order by one, adding `k * (totalCost - prefC[p])`.
- `dp[p]` already contains the variable cost for the prefix ending at `p`, excluding this cut penalty.
- The final `k * totalCost` adds the base order-1 cost for all cost elements.
- This matches Example 1: `nums = [3,1,4]`, `cost = [4,6,6]`, `k = 1` gives `110`.
- This matches Example 2: the given arrays with `k = 7` give `985`.

## Complexity Analysis

- **Time Complexity:** `O(n²)` because for each `r`, the algorithm checks all previous boundaries `p < r`.
- **Space Complexity:** `O(n)` for prefix sums and the `dp` array.
- **Integer Size:** PHP integers are sufficient for the given constraints on 64-bit platforms.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**