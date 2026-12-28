3964\. Minimum Lights to Illuminate a Road

**Difficulty:** Medium

**Topics:** `Staff`, `Array`, `Prefix Sum`, `Biweekly Contest 185`

You are given an integer array `lights` of length `n`, representing positions 0 through `n - 1` on a road.

For each position `i`:

- If `lights[i] = v`, where `v > 0`, there is a working bulb at position `i` that **illuminates** every position from `max(0, i - v)` to `min(n - 1, i + v)`, inclusive.
- If `lights[i] = 0`, there is no working bulb at position `i`.

A position is **visible** if it is illuminated by **at least** one working bulb.

You may install **additional** bulbs at **any** positions. Each additional bulb installed at position `j` **illuminates** positions from `max(0, j - 1)` to `min(n - 1, j + 1)`, inclusive.

Return _the minimum number of additional bulbs required to make **every** position on the road visible_.

**Example 1:**

- **Input:** lights = [0,0,0,0]
- **Output:** 2
- **Explanation:**
    - One optimal placement is:
         - Install an additional bulb at position 1, illuminating positions `[0, 1, 2]`.
         - Install an additional bulb at position 3, illuminating positions `[2, 3]`.
    - Therefore, the minimum number of additional bulbs required is 2.

**Example 2:**

- **Input:** lights = [0,0,0,2,0]
- **Output:** 1
- **Explanation:**
  - Since `lights[3] = 2`, the working bulb at position 3 illuminates positions `[1, 2, 3, 4]`.
  - Installing an additional bulb at position 1 illuminates positions `[0, 1, 2]`, making every position visible.
  - Therefore, the minimum number of additional bulbs required is 1.

**Example 3:**

- **Input:** lights = [1]
- **Output:** 0

**Example 4:**

- **Input:** lights = [0]
- **Output:** 1

**Example 5:**

- **Input:** lights = [1,1,1,1,1]
- **Output:** 0

**Example 6:**

- **Input:** lights = [3,0,0,0,0]
- **Output:** 1

**Example 7:**

- **Input:** lights = [0,0,0,0,0]
- **Output:** 2

**Example 8:**

- **Input:** lights = [2,0,0,0,2]
- **Output:** 0

**Example 9:**

- **Input:** lights = [0,0,0,1,0,0,0]
- **Output:** 2

**Example 10:**

- **Input:** lights = [0,0,1,0,0]
- **Output:** 2

**Example 11:**

- **Input:** lights = [0,1,0,0,0]
- **Output:** 1

**Example 12:**

- **Input:** lights = [100,0,0,0,0]
- **Output:** 0

**Example 13:**

- **Input:** lights = [0,0,0,0,0,0,0]
- **Output:** 3

**Example 14:**

- **Input:** lights = [0,0,0,0,0,0]
- **Output:** 2

**Example 15:**

- **Input:** lights = [0,0,0,...,0] (100000 zeros)
- **Output:** 33334

**Constraints:**

- `1 <= n == lights.length <= 10⁵`
- `0 <= lights[i] <= n`


**Hint:**

1. First mark all positions already visible from the existing working bulbs.
2. Then scan the road from left to right. Whenever you find the first invisible position `i`, install a new bulb as far right as possible while still covering `i`.
3. Since each additional bulb covers distance 1, the best position is usually `i + 1`, unless it goes out of bounds. After placing it, skip all positions it covers.


**Solution:**

We solve the "Minimum Lights to Illuminate a Road" problem by first computing which positions are already visible from existing working bulbs using a difference array with prefix sums in O(n) time, then applying a greedy left-to-right scan. Whenever we encounter the first invisible position `i`, we install a new bulb at the rightmost valid position that still covers `i` — namely `i + 1` (clamped at road boundaries) — which illuminates `i`, `i+1`, and `i+2`. We then skip these three positions and repeat. This greedy choice is optimal because placing the new bulb as far right as possible maximizes future coverage while still resolving the leftmost uncovered position.

## Approach

- **Mark existing coverage efficiently** using a difference array (`diff`) of size `n + 1`.
- For each working bulb at index `i` with value `v > 0`, compute its clamped coverage range `[max(0, i - v), min(n - 1, i + v)]` and increment `diff[left]`, decrement `diff[right + 1]`.
- **Compute visibility** with a prefix sum over `diff` to produce a boolean `visible` array.
- **Greedy scan** from left to right:
  - Skip positions already visible.
  - On the first invisible position `i`, place a bulb at `i + 1` (which covers `i`, `i+1`, `i+2`).
  - Advance the pointer past the last covered position (`i + 2`, clamped to `n - 1`).
- Repeat until the end of the road is reached; the count of placed bulbs is the answer.

Let's implement this solution in PHP: **[3964. Minimum Lights to Illuminate a Road](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003964-minimum-lights-to-illuminate-a-road/solution.php)**

```php
<?php
/**
 * @param Integer[] $lights
 * @return Integer
 */
function minLights(array $lights): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo minLights([0, 0, 0, 0]) .  "\n";                   // Output: 2
echo minLights([0, 0, 0, 2, 0]) .  "\n";                // Output: 1
echo minLights([1]) .  "\n";                            // Output: 0
echo minLights([0]) .  "\n";                            // Output: 1
echo minLights([1, 1, 1, 1, 1]) .  "\n";                // Output: 0
echo minLights([3, 0, 0, 0, 0]) .  "\n";                // Output: 1
echo minLights([0, 0, 0, 0, 0]) .  "\n";                // Output: 2
echo minLights([2, 0, 0, 0, 2]) .  "\n";                // Output: 0
echo minLights([0, 0, 0, 1, 0, 0, 0]) .  "\n";          // Output: 2
echo minLights([0, 0, 1, 0, 0]) .  "\n";                // Output: 2
echo minLights([0, 1, 0, 0, 0]) .  "\n";                // Output: 1
echo minLights([100, 0, 0, 0, 0]) .  "\n";              // Output: 0
echo minLights([0, 0, 0, 0, 0, 0, 0]) .  "\n";          // Output: 3
echo minLights([0, 0, 0, 0, 0, 0]) .  "\n";             // Output: 2
echo minLights(array_fill(0, 100000, 0)) .  "\n";       // Output: 33334
?>
```

## Explanation

- **Difference array + prefix sum:** Each existing bulb contributes a range-add operation. Using a difference array turns all range additions into O(1) work per bulb, and a single prefix-sum pass materializes visibility in O(n). This avoids the O(n²) cost of naive per-bulb marking.
- **Greedy validity:** When position `i` is uncovered, any valid solution must place a bulb at some position `j ∈ [i - 1, i + 1]` so that `i` is covered. Among these, `j = i + 1` (clamped if `i + 1 ≥ n`) covers the furthest-right positions, so it dominates every other choice — standard interval-covering exchange argument.
- **Skipping logic:** After placing a bulb at `i + 1`, positions `i`, `i + 1`, `i + 2` are guaranteed illuminated. The code jumps to `min(n - 1, i + 2) + 1`, so it never wastes time re-checking covered positions.
- **Boundary handling:** If `i + 1 ≥ n` (i.e., `i = n - 1`), the bulb conceptually sits at the last position; the code still clamps `lastCovered` to `n - 1`, and the loop terminates correctly without out-of-bounds access.
- **Interaction with pre-existing visibility:** The `visible` array is computed once from original bulbs. Newly placed bulbs do not update `visible`, but this is safe because the pointer skips past every position a newly placed bulb covers, so those entries are never consulted again.
- **No double-counting:** Because the scan strictly advances past each placed bulb's coverage, no position is covered or counted twice.

## Complexity Analysis

- **Time Complexity**: _**O(n)**_ One pass to build `diff`, one pass for prefix sums, one pass for the greedy scan.
- **Space Complexity**: _**O(n)**_ `diff` array of size `n + 1` and `visible` array of size `n`.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**