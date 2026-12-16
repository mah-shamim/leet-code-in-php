3738\. Longest Non-Decreasing Subarray After Replacing at Most One Element

**Difficulty:** Medium

**Topics:** `Staff`, `Array`, `Dynamic Programming`, `Biweekly Contest 169`

You are given an integer array `nums`.

You are allowed to replace **at most** one element in the array with any other integer value of your choice.

Return the length of the **longest non-decreasing** **subarray[^1]** that can be obtained after performing at most one replacement.

An array is said to be **non-decreasing** if each element is greater than or equal to its previous one (if it exists).

[^1]: **Subarray:** A **subarray** is a contiguous sequence of elements within an array.

**Example 1:**

- **Input:** nums = [1,2,3,1,2]
- **Output:** 4
- **Explanation:**
    - Replacing `nums[3] = 1` with 3 gives the array [1, 2, 3, 3, 2].
    - The longest non-decreasing subarray is [1, 2, 3, 3], which has a length of 4.

**Example 2:**

- **Input:** nums = [2,2,2,2,2]
- **Output:** 5
- **Explanation:** All elements in `nums` are equal, so it is already non-decreasing and the entire `nums` forms a subarray of length 5.

**Example 3:**

- **Input:** nums = [1]
- **Output:** 1

**Example 4:**

- **Input:** nums = [5,4,3,2,1]
- **Output:** 2

**Example 5:**

- **Input:** nums = [1,2,3,4,5]
- **Output:** 5

**Example 6:**

- **Input:** nums = [3,1,2]
- **Output:** 3

**Example 7:**

- **Input:** nums = [1,3,2,4]
- **Output:** 4

**Example 8:**

- **Input:** nums = [10,1,2,3,4]
- **Output:** 5

**Example 9:**

- **Input:** nums = [1,2,5,3,4]
- **Output:** 5

**Example 10:**

- **Input:** nums = [-1,0,-2]
- **Output:** 3

**Example 11:**

- **Input:** nums = [4,2,3,1]
- **Output:** 3

**Example 12:**

- **Input:** nums = [1,5,4,5,6]
- **Output:** 5

**Example 13:**

- **Input:** nums = [2,1]
- **Output:** 2

**Example 14:**

- **Input:** nums = [3,2,1,2,3]
- **Output:** 4


**Constraints:**

- `1 <= nums.length <= 10⁵`
- ``-10⁹ <= nums[i] <= 10⁹`

**Hint:**

1. Use prefix and suffix arrays
2. Create a prefix array where `pref[i]` denotes the maximum-length non-decreasing subarray ending at `i`
3. Create a suffix array where `suff[i]` denotes the maximum-length non-decreasing subarray starting at `i`
4. Let the initial maximum be `max(max(pref), max(suff))`
5. For each index `i`, try to combine the prefix ending at `i - 1` and the suffix starting at `i + 1` if possible; also consider the maximum without combining them


**Solution:**

We solve this problem by precomputing two auxiliary arrays: `pref[i]` (the length of the longest non-decreasing subarray **ending** at index `i`) and `suff[i]` (the length of the longest non-decreasing subarray **starting** at index `i`). With these arrays, we can evaluate every possible "replacement position" `i` in O(1) time by checking whether the left segment (ending at `i-1`) and the right segment (starting at `i+1`) can be bridged by a single replaced value. The overall complexity is **O(n)** time and **O(n)** space.

## Approach

- **Compute `pref` array:** Traverse left-to-right. If `nums[i] >= nums[i-1]`, then `pref[i] = pref[i-1] + 1`; otherwise reset to `1`.
- **Compute `suff` array:** Traverse right-to-left. If `nums[i] <= nums[i+1]`, then `suff[i] = suff[i+1] + 1`; otherwise reset to `1`.
- **Baseline answer:** Take the maximum of all `pref[i]` and `suff[i]` values — this covers the "no replacement needed" case.
- **Try replacing each index `i`:**
  - `left = pref[i-1]` (or `0` if `i == 0`)
  - `right = suff[i+1]` (or `0` if `i == n-1`)
  - **One-sided merge:** `max(left, right) + 1` — the replaced element can always extend either side by 1.
  - **Two-sided merge:** If `left > 0 && right > 0 && nums[i-1] <= nums[i+1]`, we can pick a value between `nums[i-1]` and `nums[i+1]` to join both segments: `left + 1 + right`.
- **Return** the maximum found.

Let's implement this solution in PHP: **[3738. Longest Non-Decreasing Subarray After Replacing at Most One Element](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003738-longest-non-decreasing-subarray-after-replacing-at-most-one-element/solution.php)**

```php
<?php
/**
 * @param Integer[] $nums
 * @return Integer
 */
function longestSubarray(array $nums): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo longestSubarray([1,2,3,1,2]) .  "\n";          // Output: 4
echo longestSubarray([2,2,2,2,2]) .  "\n";          // Output: 5
echo longestSubarray([1]) .  "\n";                  // Output: 1
echo longestSubarray([5,4,3,2,1]) .  "\n";          // Output: 2
echo longestSubarray([1,2,3,4,5]) .  "\n";          // Output: 5
echo longestSubarray([3,1,2]) .  "\n";              // Output: 3
echo longestSubarray([1,3,2,4]) .  "\n";            // Output: 4
echo longestSubarray([10,1,2,3,4]) .  "\n";         // Output: 5
echo longestSubarray([1,2,5,3,4]) .  "\n";          // Output: 5
echo longestSubarray([-1,0,-2]) .  "\n";            // Output: 3  ← corrected (see note)
echo longestSubarray([4,2,3,1]) .  "\n";            // Output: 3
echo longestSubarray([1,5,4,5,6]) .  "\n";          // Output: 5
echo longestSubarray([2,1]) .  "\n";                // Output: 2
echo longestSubarray([3,2,1,2,3]) .  "\n";          // Output: 4
?>
```

## Explanation

- **Why prefix/suffix arrays work:** Any non-decreasing subarray that uses a replaced element at index `i` must consist of:
  1. A non-decreasing run ending at `i-1` (captured by `pref[i-1]`),
  2. The replaced element at `i`,
  3. A non-decreasing run starting at `i+1` (captured by `suff[i+1]`).
- **Why the bridge condition `nums[i-1] <= nums[i+1]` matters:** The replaced value must be `>= nums[i-1]` (to keep the left part non-decreasing) and `<= nums[i+1]` (to keep the right part non-decreasing). A valid integer exists iff `nums[i-1] <= nums[i+1]`. Since integers are unbounded, we can always pick `nums[i-1]` itself.
- **Edge cases:**
  - Replacing the first or last element: `left` or `right` is `0`, so we get `max(left, right) + 1` — still handled correctly.
  - The array is already non-decreasing: `pref` and `suff` naturally produce `n`, no replacement improves it.
- **"At most one" replacement:** The baseline `max(pref[i], suff[i])` handles the zero-replacement case, so the algorithm never *requires* a replacement.

## Complexity Analysis

• **Time Complexity**: _**`O(n)`**_ Three linear passes: build `pref`, build `suff`, and evaluate each index `i` in _**O(1)**_.
• **Space Complexity**: _**`O(n)`**_ Two auxiliary arrays `pref` and `suff`, each of size `n`.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**