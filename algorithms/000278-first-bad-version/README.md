278\. First Bad Version

**Difficulty:** Easy

**Topics:** `Binary Search`, `Interactive`

You are a product manager and currently leading a team to develop a new product. Unfortunately, the latest version of your product fails the quality check. Since each version is developed based on the previous version, all the versions after a bad version are also bad.

Suppose you have `n` versions `[1, 2, ..., n]` and you want to find out the first bad one, which causes all the following ones to be bad.

You are given an API `bool isBadVersion(version)` which returns whether `version` is bad. Implement a function to find the first bad version. You should minimize the number of calls to the API.

**Example 1:**

- **Input:** n = 5, bad = 4
- **Output:** 4
- **Explanation:**
  - call isBadVersion(3) -> false
  - call isBadVersion(5) -> true
  - call isBadVersion(4) -> true
  - Then 4 is the first bad version.

**Example 2:**

- **Input:** n = 1, bad = 1
- **Output:** 1

**Example 3:**

- **Input:** n = 10, bad = 1
- **Output:** 1

**Example 4:**

- **Input:** n = 10, bad = 10
- **Output:** 10

**Example 5:**

- **Input:** n = 2, bad = 1
- **Output:** 1

**Example 6:**

- **Input:** n = 2, bad = 2
- **Output:** 2

**Example 7:**

- **Input:** n = 100, bad = 50
- **Output:** 50

**Example 8:**

- **Input:** n = 2147483647, bad = 2147483647
- **Output:** 2147483647

**Example 9:**

- **Input:** n = 2147483647, bad = 1
- **Output:** 1

**Example 10:**

- **Input:** n = 9, bad = 7
- **Output:** 7

**Constraints:**

- `1 <= bad <= n <= 2³¹ - 1`


**Similar Questions:**

1. [34. Find First and Last Position of Element in Sorted Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000034-find-first-and-last-position-of-element-in-sorted-array)
2. [35. Search Insert Position](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000035-search-insert-position)
3. [374. Guess Number Higher or Lower](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000374-guess-number-higher-or-lower)


**Solution:**

We use binary search over the monotonic version sequence to find the first version for which `isBadVersion(version)` returns `true`, minimizing API calls.

## Approach

- Maintain a search range `[left, right]`, initially `[1, n]`.
- Compute the midpoint safely as `left + intdiv(right - left, 2)` to avoid integer overflow.
- If `isBadVersion(mid)` is `true`, the first bad version is at `mid` or to its left, so set `right = mid`.
- If `isBadVersion(mid)` is `false`, all versions up to `mid` are good, so set `left = mid + 1`.
- Repeat until `left == right`; that position is the first bad version.

Let's implement this solution in PHP: **[278. First Bad Version](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000278-first-bad-version/solution.php)**

```php
<?php
/**
 * @param Integer $n
 * @return Integer
 */
function firstBadVersion(int $n): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo firstBadVersion(5) .  "\n";                            // Output: 4
echo firstBadVersion(1) .  "\n";                            // Output: 1
echo firstBadVersion(10) .  "\n";                           // Output: 1
echo firstBadVersion(10) .  "\n";                           // Output: 10
echo firstBadVersion(2) .  "\n";                            // Output: 1
echo firstBadVersion(2) .  "\n";                            // Output: 2
echo firstBadVersion(100) .  "\n";                          // Output: 50
echo firstBadVersion(2147483647) .  "\n";                   // Output: 2147483647
echo firstBadVersion(2147483647) .  "\n";                   // Output: 1
echo firstBadVersion(9) .  "\n";                            // Output: 7
?>
```

## Explanation

- The predicate `isBadVersion(x)` is monotonic: once a version is bad, every later version is also bad.
- Binary search is therefore valid because the answer separates the sequence into good versions followed by bad versions.
- Setting `right = mid` when `mid` is bad keeps the candidate answer inside the range.
- Setting `left = mid + 1` when `mid` is good safely discards all versions up to `mid`.
- The loop terminates when the range narrows to a single version, which must be the first bad version.

## Complexity Analysis

- **Time Complexity:** `O(log n)` — each iteration halves the search range.
- **Space Complexity:** `O(1)` — only a few integer variables are used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**