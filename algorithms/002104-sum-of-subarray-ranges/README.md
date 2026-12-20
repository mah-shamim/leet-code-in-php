2104\. Sum of Subarray Ranges

**Difficulty:** Medium

**Topics:** `Senior`, `Array`, `Stack`, `Monotonic Stack`, `Weekly Contest 271`

You are given an integer array `nums`. The **range** of a subarray of `nums` is the difference between the largest and smallest element in the subarray.

Return _the **sum of all** subarray ranges of `nums`_.

A subarray is a contiguous **non-empty** sequence of elements within an array.

**Example 1:**

- **Input:** nums = [1,2,3]
- **Output:** 4
- **Explanation:** 
    - The 6 subarrays of nums are the following:
         - [1], range = largest - smallest = 1 - 1 = 0
         - [2], range = 2 - 2 = 0
         - [3], range = 3 - 3 = 0
         - [1,2], range = 2 - 1 = 1
         - [2,3], range = 3 - 2 = 1
         - [1,2,3], range = 3 - 1 = 2
    - So the sum of all ranges is 0 + 0 + 0 + 1 + 1 + 2 = 4.

**Example 2:**

- **Input:** nums = [1,3,3]
- **Output:** 4
- **Explanation:** 
    - The 6 subarrays of nums are the following:
         - [1], range = largest - smallest = 1 - 1 = 0
         - [3], range = 3 - 3 = 0
         - [3], range = 3 - 3 = 0
         - [1,3], range = 3 - 1 = 2
         - [3,3], range = 3 - 3 = 0
         - [1,3,3], range = 3 - 1 = 2
    - So the sum of all ranges is 0 + 0 + 0 + 2 + 0 + 2 = 4.

**Example 3:**

- **Input:** nums = [4,-2,-3,4,1]
- **Output:** 59
- **Explanation:** The sum of all subarray ranges of nums is 59.

**Example 4:**

- **Input:** nums = [1]
- **Output:** 0

**Example 5:**

- **Input:** nums = [5,5,5]
- **Output:** 0

**Example 6:**

- **Input:** nums = [1,2]
- **Output:** 1

**Example 7:**

- **Input:** nums = [3,1,2]
- **Output:** 5

**Example 8:**

- **Input:** nums = [-1,-2,-3]
- **Output:** 4

**Example 9:**

- **Input:** nums = [1,2,3,4]
- **Output:** 10

**Example 10:**

- **Input:** nums = [0,0,1]
- **Output:** 2

**Example 11:**

- **Input:** nums = [2,1,2,1,2]
- **Output:** 12

**Example 12:**

- **Input:** nums = [1000000000,-1000000000]
- **Output:** 2000000000

**Constraints:**

- `1 <= nums.length <= 1000`
- `-10⁹ <= nums[i] <= 10⁹`

**Follow-up:** Could you find a solution with `O(n)` time complexity?


**Hint:**

1. Can you get the max/min of a certain subarray by using the max/min of a smaller subarray within it?
2. Notice that the max of the subarray from index `i` to `j` is equal to max of (max of the subarray from index `i` to `j-1`) and `nums[j]`.


**Similar Questions:**

1. [496. Next Greater Element I](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000496-next-greater-element-i)
2. [907. Sum of Subarray Minimums](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000907-sum-of-subarray-minimums)
3. [1944. Number of Visible People in a Queue](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001944-number-of-visible-people-in-a-queue)
4. [1759. Count Number of Homogenous Substrings](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001759-count-number-of-homogenous-substrings)
5. [2281. Sum of Total Strength of Wizards](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002281-sum-of-total-strength-of-wizards)


**Solution:**

We decompose the problem into two independent subproblems — the **sum of all subarray minimums** and the **sum of all subarray maximums** — because for every subarray `range = max − min`. By linearity, the total sum of ranges equals `(sum of all subarray maximums) − (sum of all subarray minimums)`. Both sums are computed in a single pass each using a **monotonic stack with a "running sum" trick**, giving us an optimal **O(n) time / O(n) space** solution — the follow-up target.

## Approach

- **Reframe the goal:** `Sum of Ranges = Sum of all subarray Maximums − Sum of all subarray Minimums` (distributive property of summation over each subarray).
- **Reuse a known primitive:** Compute *sum of subarray minimums* with a monotonic stack; compute *sum of subarray maximums* with the mirror-image stack.
- **Monotonic stack state:** Each entry is `[value, count]`, where `count` = number of subarrays ending at the current index whose minimum (or maximum) equals `value`. The stack stores values in increasing order for mins, decreasing order for maxes.
- **Running sum technique:** Maintain `running` = sum of min (or max) values of *all subarrays ending at index `i`*. The total is the accumulation of `running` over all `i`.
- **Pop & merge:** When a new value arrives, pop entries that violate monotonicity, subtract their contribution from `running`, and add their `count` to the current entry's `count` — this re-labels those subarrays with the new dominant value.
- **Return:** `$maxSum − $minSum`.

Let's implement this solution in PHP: **[2104. Sum of Subarray Ranges](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002104-sum-of-subarray-ranges/solution.php)**

```php
<?php
/**
 * @param Integer[] $nums
 * @return Integer
 */
function subArrayRanges(array $nums): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo subArrayRanges([1, 2, 3]) .  "\n";                              // Output: 4
echo subArrayRanges([1, 3, 3]) .  "\n";                              // Output: 4
echo subArrayRanges([4, -2, -3, 4, 1]) .  "\n";                      // Output: 59
echo subArrayRanges([1]) .  "\n";                                    // Output: 0
echo subArrayRanges([5, 5, 5]) .  "\n";                              // Output: 0
echo subArrayRanges([1, 2]) .  "\n";                                 // Output: 1
echo subArrayRanges([3, 1, 2]) .  "\n";                              // Output: 5
echo subArrayRanges([-1, -2, -3]) .  "\n";                           // Output: 4
echo subArrayRanges([1, 2, 3, 4]) .  "\n";                           // Output: 10
echo subArrayRanges([0, 0, 1]) .  "\n";                              // Output: 2
echo subArrayRanges([2, 1, 2, 1, 2]) .  "\n";                        // Output: 10
echo subArrayRanges([1000000000, -1000000000]) .  "\n";              // Output: 2000000000
?>
```

## Explanation

- **Why one pass per extreme works:** For a fixed right endpoint `i`, adding `nums[i]` only affects subarrays ending at `i`. Any subarray ending at `i` whose old min ≥ `nums[i]` now has min = `nums[i]`; we pop and merge these into a single stack entry. This is amortized O(1) per index — each entry pushed and popped once.
- **`>=` for mins vs `<=` for maxes:** Using `>=` (or `<=`) collapses duplicates onto the **most recent** occurrence. Either convention is valid as long as it is applied consistently, because we only need each subarray counted exactly once with a unique "owner" for its min (or max).
- **Contribution accounting:** `running` is not the running total of answers; it is the *tail sum* — the sum of mins/maxes of subarrays **ending at `i`**. Adding it to `$minSum` after each step accumulates over all right endpoints, enumerating every subarray exactly once (via the sum over all pairs `(l, r)` with `l ≤ r = i`).
- **Handling negatives:** Nothing special is required; the stack values and `running` are just signed integers, so negative arrays work identically.
- **Difference step:** Since `max ≥ min` for every subarray, `$maxSum − $minSum` is guaranteed non-negative and equals the sum of ranges directly.

## Complexity Analysis

- **Time complexity:** `O(n)` — Each iteration pushes one element and may pop some entries; every entry is pushed once and popped at most once. The `while` loops over the entire run are amortized O(n) per pass. Two passes ⇒ O(n).
- **Space complexity:** `O(n)` — The monotonic stack can hold up to `n` entries in the worst case (strictly increasing array for the min stack, strictly decreasing for the max stack). Reused between passes, so constant multiple of `n`.
- **Comparison with naive:** The brute-force O(n²) triple-nested check (over every subarray computing min/max on the fly) or the O(n²) double-pass min/max per subarray is replaced by this O(n) technique.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**