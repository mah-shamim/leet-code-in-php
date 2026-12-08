2256\. Minimum Average Difference

**Difficulty:** Medium

**Topics:** `Senior`, `Array`, `Prefix Sum`, `Biweekly Contest 77`

You are given a **0-indexed** integer array `nums` of length `n`.

The **average difference** of the index `i` is the **absolute difference** between the average of the **first** `i + 1` elements of `nums` and the average of the **last** `n - i - 1` elements. Both averages should be **rounded down** to the nearest integer.

Return the index with the **minimum average difference**. If there are multiple such indices, return the **smallest** one.

Note:

- The **absolute difference** of two numbers is the absolute value of their difference.
- The **average** of `n` elements is the **sum** of the `n` elements divided (**integer division**) by `n`.
- The average of `0` elements is considered to be `0`.


**Example 1:**

- **Input:** nums = [2,5,3,9,5,3]
- **Output:** 3
- **Explanation:** 
  - The average difference of index 0 is: |2 / 1 - (5 + 3 + 9 + 5 + 3) / 5| = |2 / 1 - 25 / 5| = |2 - 5| = 3.
  - The average difference of index 1 is: |(2 + 5) / 2 - (3 + 9 + 5 + 3) / 4| = |7 / 2 - 20 / 4| = |3 - 5| = 2.
  - The average difference of index 2 is: |(2 + 5 + 3) / 3 - (9 + 5 + 3) / 3| = |10 / 3 - 17 / 3| = |3 - 5| = 2.
  - The average difference of index 3 is: |(2 + 5 + 3 + 9) / 4 - (5 + 3) / 2| = |19 / 4 - 8 / 2| = |4 - 4| = 0.
  - The average difference of index 4 is: |(2 + 5 +
  - The average difference of index 3 is the minimum average difference so return 3.

**Example 2:**

- **Input:** nums = [0]
- **Output:** 0
- **Explanation:**
  - The only index is 0 so return 0.
  - The average difference of index 0 is: |0 / 1 - 0| = |0 - 0| = 0.
    **Example 3:**

- **Input:** nums = [1]
- **Output:** 0

**Example 4:**

- **Input:** nums = [5,5,5]
- **Output:** 0

**Example 5:**

- **Input:** nums = [0,0,0]
- **Output:** 0

**Example 6:**

- **Input:** nums = [1,2,3,4,5]
- **Output:** 0

**Example 7:**

- **Input:** nums = [4,2,0]
- **Output:** 2

**Example 8:**

- **Input:** nums = [100000]
- **Output:** 0

**Example 9:**

- **Input:** nums = [1,1,1,1,1]
- **Output:** 0

**Constraints:**

- `1 <= nums.length <= 10⁵`
- `0 <= nums[i] <= 10⁵`


**Hint:**

1. How can we use precalculation to efficiently calculate the average difference at an index?
2. Create a prefix and/or suffix sum array.


**Similar Questions:**

1. [805. Split Array With Same Average](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000805-split-array-with-same-average)
2. [2270. Number of Ways to Split Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002270-number-of-ways-to-split-array)


**Solution:**

We solve this problem using a running prefix sum and the total array sum, allowing each index’s left and right averages to be computed in constant time. We track the minimum average difference and update the answer only when a strictly smaller difference is found, which naturally preserves the smallest index in case of ties.

## Approach

- Compute the total sum of `nums`.
- Maintain a running `prefix` sum while iterating through the array.
- For each index `i`:
  - Left average = `prefix / (i + 1)` using integer division.
  - Right sum = `total - prefix`.
  - Right length = `n - i - 1`.
  - Right average = `right sum / right length` if right length is greater than `0`, otherwise `0`.
  - Compute the absolute difference between the two averages.
- Track the minimum difference and its index.
- Return the index with the smallest average difference; ties are handled by updating only when the difference is strictly smaller.

Let's implement this solution in PHP: **[2256. Minimum Average Difference](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002256-minimum-average-difference/solution.php)**

```php
<?php
/**
 * @param Integer[] $nums
 * @return Integer
 */
function minimumAverageDifference(array $nums): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo minimumAverageDifference([2,5,3,9,5,3]) . "\n";       // Output: 3
echo minimumAverageDifference([0]) . "\n";                 // Output: 0
echo minimumAverageDifference([1]) . "\n";                 // Output: 0
echo minimumAverageDifference([5,5,5]) . "\n";             // Output: 0
echo minimumAverageDifference([0,0,0]) . "\n";             // Output: 0
echo minimumAverageDifference([1,2,3,4,5]) . "\n";         // Output: 0
echo minimumAverageDifference([4,2,0]) . "\n";             // Output: 2
echo minimumAverageDifference([100000]) . "\n";            // Output: 0
echo minimumAverageDifference([1,1,1,1,1]) . "\n";         // Output: 0
?>
```

## Explanation

- The prefix sum avoids recomputing the sum of the first `i + 1` elements for every index.
- The right-side sum is obtained as `total - prefix`, so no suffix array is required.
- Integer division is used because both averages must be rounded down.
- When `i == n - 1`, the right part is empty, so its average is defined as `0`.
- Because we update the answer only when `diff < minDiff`, the first occurrence of the minimum difference is kept, satisfying the smallest-index tie rule.

## Complexity Analysis

- **Time Complexity:** `O(n)` — one pass to compute the total sum and one pass to evaluate each index.
- **Space Complexity:** `O(1)` — only a few scalar variables are used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**