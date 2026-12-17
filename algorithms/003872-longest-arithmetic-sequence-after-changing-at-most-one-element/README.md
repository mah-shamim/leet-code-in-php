3872\. Longest Arithmetic Sequence After Changing At Most One Element

**Difficulty:** Medium

**Topics:** `Staff`, `Array`, `Enumeration`, `Weekly Contest 493`

You are given an integer array `nums`.

A **subarray[^1]** is **arithmetic** if the difference between consecutive elements in the subarray is constant.

You can replace **at most one** element in `nums` with any **integer**. Then, you select an arithmetic subarray from `nums`.

Return an integer denoting the **maximum** length of the arithmetic subarray you can select.

[^1]: **Subarray:** A **subarray** is a contiguous sequence of elements within an array.

**Example 1:**

- **Input:** nums = [9,7,5,10,1]
- **Output:** 5
- **Explanation:**
  - Replace `nums[3] = 10` with 3. The array becomes `[9, 7, 5, 3, 1]`.
  - Select the subarray <code>**[<ins>9, 7, 5, 3, 1</ins>]**</code>, which is arithmetic because consecutive elements have a common difference of -2.


**Example 2:**

- **Input:** nums = [1,2,6,7]
- **Output:** 3
- **Explanation:**
  - Replace `nums[0] = 1` with -2. The array becomes `[-2, 2, 6, 7]`.
  - Select the subarray <code>**[<ins>-2, 2, 6, 7</ins>]**</code>, which is arithmetic because consecutive elements have a common difference of 4.

**Example 3:**

- **Input:** nums = [5, 5, 5, 5]
- **Output:** 4

**Example 4:**

- **Input:** nums = [1, 2, 3, 4]
- **Output:** 4

**Example 5:**

- **Input:** nums = [1, 5, 9, 13, 100]
- **Output:** 5

**Example 6:**

- **Input:** nums = [1, 2, 3, 10, 11, 12]
- **Output:** 4

**Example 7:**

- **Input:** nums = [1, 5, 5, 5]
- **Output:** 4

**Example 8:**

- **Input:** nums = [1, 1, 1, 5]
- **Output:** 4

**Example 9:**

- **Input:** nums = [1, 10, 3, 5, 7]
- **Output:** 4

**Example 10:**

- **Input:** nums = [1, 5, 9, 13, 20, 24, 28, 32]
- **Output:** 5

**Example 11:**

- **Input:** nums = [1, 3, 5, 7, 100, 102, 104, 106]
- **Output:** 5

**Example 12:**

- **Input:** nums = [4, 8, 12, 100, 108, 112, 116]
- **Output:** 4


**Constraints:**

- `4 <= nums.length <= 10⁵`
- `1 <= nums[i] <= 10⁵`


**Hint:**

1. Precompute `L[i]` = length of longest arithmetic subarray ending at `i` using fixed differences.
2. Precompute `R[i]` = length of longest arithmetic subarray starting at `i`.
3. For each index `i` as the replaced element, check if neighbors allow a common difference `d = (nums[i+1] - nums[i-1]) / 2` and combine `L[i-1]` and `R[i+1]`.
4. Also consider extending only left or only right, and take the maximum over all positions.


**Solution:**

We analyze an `O(n)` PHP solution for finding the longest arithmetic subarray after replacing at most one element. The algorithm precomputes left (`L[i]`) and right (`R[i]`) arithmetic-run lengths, then tries each index as the replaced position, combining compatible runs on both sides when the required replacement value is an integer. This yields linear time and linear space, comfortably handling `n ≤ 10⁵`.

## Approach

- **Precompute `L[i]`** — the length of the longest arithmetic subarray **ending** at index `i` in the original array (using consecutive differences).
- **Precompute `R[i]`** — the length of the longest arithmetic subarray **starting** at index `i` in the original array.
- **Baseline answer** — `max(L)` covers the case where no replacement is needed.
- **Enumerate each index `i` as the replaced position** and consider three cases:
  - **Extend only left**: `L[i-1] + 1` — always achievable by setting the replacement to `nums[i-1] + d_left`.
  - **Extend only right**: `1 + R[i+1]` — always achievable by setting the replacement to `nums[i+1] - d_right`.
  - **Extend both sides**: requires `nums[i+1] - nums[i-1]` to be **even** so the replacement is an integer; set `d = (nums[i+1] - nums[i-1]) / 2`, then verify that the left run's last difference and the right run's first difference both equal `d` before combining.
- **Track the maximum** across all positions and return it.

Let's implement this solution in PHP: **[3872. Longest Arithmetic Sequence After Changing At Most One Element](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003872-longest-arithmetic-sequence-after-changing-at-most-one-element/solution.php)**

```php
<?php
/**
 * @param Integer[] $nums
 * @return Integer
 */
function longestArithmetic(array $nums): int
{
    $n = count($nums);

    // L[i] = longest arithmetic subarray ending at i
    // R[i] = longest arithmetic subarray starting at i
    $L = array_fill(0, $n, 1);
    $R = array_fill(0, $n, 1);

    if ($n >= 2) {
        $L[1] = 2;
        for ($i = 2; $i < $n; $i++) {
            if ($nums[$i] - $nums[$i - 1] === $nums[$i - 1] - $nums[$i - 2]) {
                $L[$i] = $L[$i - 1] + 1;
            } else {
                $L[$i] = 2;
            }
        }

        $R[$n - 2] = 2;
        for ($i = $n - 3; $i >= 0; $i--) {
            if ($nums[$i + 1] - $nums[$i] === $nums[$i + 2] - $nums[$i + 1]) {
                $R[$i] = $R[$i + 1] + 1;
            } else {
                $R[$i] = 2;
            }
        }
    }

    // No replacement needed.
    $ans = max($L);

    // Try replacing nums[$i].
    for ($i = 0; $i < $n; $i++) {
        // Extend only to the left.
        if ($i > 0) {
            $ans = max($ans, $L[$i - 1] + 1);
        }

        // Extend only to the right.
        if ($i + 1 < $n) {
            $ans = max($ans, 1 + $R[$i + 1]);
        }

        // Extend to both sides.
        if ($i > 0 && $i + 1 < $n) {
            $diff = $nums[$i + 1] - $nums[$i - 1];

            // Replacement must be an integer, so diff must be even.
            if ($diff % 2 === 0) {
                $d = intdiv($diff, 2);

                $leftLen = 1;
                if ($i >= 2 && $nums[$i - 1] - $nums[$i - 2] === $d) {
                    $leftLen = $L[$i - 1];
                }

                $rightLen = 1;
                if ($i + 2 < $n && $nums[$i + 2] - $nums[$i + 1] === $d) {
                    $rightLen = $R[$i + 1];
                }

                $ans = max($ans, $leftLen + 1 + $rightLen);
            }
        }
    }

    return $ans;
}

// Test cases
echo longestArithmetic([9,7,5,10,1]) .  "\n";               // Output: 5
echo longestArithmetic([1,2,6,7]) .  "\n";                  // Output: 3
echo longestArithmetic([5,5,5,5]) .  "\n";                  // Output: 4
echo longestArithmetic([1,2,3,4]) .  "\n";                  // Output: 4
echo longestArithmetic([1,5,9,13,100]) .  "\n";             // Output: 5
echo longestArithmetic([1,2,3,10,11,12]) .  "\n";           // Output: 4
echo longestArithmetic([1,5,5,5]) .  "\n";                  // Output: 4
echo longestArithmetic([1,1,1,5]) .  "\n";                  // Output: 4
echo longestArithmetic([1,10,3,5,7]) .  "\n";               // Output: 4
echo longestArithmetic([1,5,9,13,20,24,28,32]) .  "\n";     // Output: 5
echo longestArithmetic([1,3,5,7,100,102,104,106]) .  "\n";  // Output: 5
echo longestArithmetic([4,8,12,100,108,112,116]) .  "\n";   // Output: 4
?>
```

## Explanation

- **`L` and `R` arrays** capture the natural arithmetic runs in the original array without any modification. `L[0] = 1`, `L[1] = 2` as base cases; from index 2 onward, extend if the current difference equals the previous difference.
- **Extending only left** is always valid because the replacement can be chosen as `nums[i-1] + (L's common difference)` — any integer is allowed. No parity check is needed.
- **Extending only right** is symmetric: the replacement is `nums[i+1] - (R's common difference)`.
- **Extending both sides** is the interesting case:
  - The replacement must equal `(nums[i-1] + nums[i+1]) / 2`, which is an integer **iff** `nums[i+1] - nums[i-1]` is even.
  - The common difference `d` is fixed by the neighbors: `d = (nums[i+1] - nums[i-1]) / 2`.
  - To pull in the full `L[i-1]` run, its last step (`nums[i-1] - nums[i-2]`) must equal `d`; otherwise only `nums[i-1]` itself participates (left length = 1).
  - Symmetrically, to pull in `R[i+1]`, its first step (`nums[i+2] - nums[i+1]`) must equal `d`; otherwise right length = 1.
  - This is safe because each run is internally arithmetic — if its boundary step matches `d`, every step inside it matches `d`.
- **Integer division** — PHP's `intdiv` and `%` handle negative values correctly (`-4 % 2 === 0`, `intdiv(-4, 2) === -2`), so the parity check and division are reliable even for descending sequences.
- **No-replacement case** is covered by initializing `ans = max(L)`.
- **Edge indices** (`i = 0` or `i = n-1`) only allow one-sided extension, which the code handles naturally via the `i > 0` and `i + 1 < n` guards.

## Complexity Analysis

- **Time Complexity**: _**O(n)**_ One pass to build `L`, one pass to build `R`, one pass enumerating replacement positions — constant work per index.
- **Space Complexity**: _**O(n)**_ Two auxiliary arrays (`L` and `R`) of length `n`.
- **Arithmetic Complexity**: _**O(1)**_ All diffs and midpoints fit comfortably in 64-bit PHP integers (values ≤ `10⁵`).

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**