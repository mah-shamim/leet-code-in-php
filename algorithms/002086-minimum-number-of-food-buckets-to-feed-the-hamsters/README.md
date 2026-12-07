2086\. Minimum Number of Food Buckets to Feed the Hamsters

**Difficulty:** Medium

**Topics:** `Senior`, `String`, `Dynamic Programming`, `Greedy`, `Biweekly Contest 66`

You are given a 0-indexed string `hamsters` where `hamsters[i]` is either:

- `'H'` indicating that there is a hamster at index `i`, or
- `'.'` indicating that index `i` is empty.

You will add some number of food buckets at the empty indices in order to feed the hamsters. A hamster can be fed if there is at least one food bucket to its left or to its right. More formally, a hamster at index `i` can be fed if you place a food bucket at index `i - 1` **and/or** at index `i + 1`.

Return _the minimum number of food buckets you should **place at empty indices** to feed all the hamsters or `-1` if it is impossible to feed all of them_.

**Example 1:**

![example1](https://assets.leetcode.com/uploads/2022/11/01/example1.png)

- **Input:** hamsters = "H..H"
- **Output:** 2
- **Explanation:** 
  - We place two food buckets at indices 1 and 2.
  - It can be shown that if we place only one food bucket, one of the hamsters will not be fed.

**Example 2:**

![example2](https://assets.leetcode.com/uploads/2022/11/01/example2.png)

- **Input:** hamsters = ".H.H."
- **Output:** 1
- **Explanation:** We place one food bucket at index 2.

**Example 3:**

![example3](https://assets.leetcode.com/uploads/2022/11/01/example3.png)

- **Input:** hamsters = ".HHH."
- **Output:** -1
- **Explanation:** If we place a food bucket at every empty index as shown, the hamster at index 2 will not be able to eat.

**Example 4:**

- **Input:** hamsters = "H"
- **Output:** -1

**Example 5:**

- **Input:** hamsters = ".H."
- **Output:** 1

**Example 6:**

- **Input:** hamsters = "H.H"
- **Output:** 1

**Example 7:**

- **Input:** hamsters = "HH."
- **Output:** -1

**Example 8:**

- **Input:** hamsters = ".HH"
- **Output:** -1

**Example 9:**

- **Input:** hamsters = "H...H"
- **Output:** 2

**Example 10:**

- **Input:** hamsters = "..H.."
- **Output:** 1

**Example 11:**

- **Input:** hamsters = "H.H.H"
- **Output:** 2

**Example 12:**

- **Input:** hamsters = "H.H.H."
- **Output:** 2

**Constraints:**

- `1 <= hamsters.length <= 105`
- `hamsters[i]` is either `'H'` or `'.'`.


**Hint:**

1. When is it impossible to feed all the hamsters?
2. When one or more hamsters do not have an empty space adjacent to it.
3. Assuming all previous hamsters are fed. If there is a hamster at index `i` and you are able to place a bucket at index `i - 1` or `i + 1`, where should you put it?
4. It is always better to place a bucket at index `i + 1` because it can feed the next hamster as well.


**Similar Questions:**

1. [1989. Maximum Number of People That Can Be Caught in Tag](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001989-maximum-number-of-people-that-can-be-caught-in-tag)
2. [2021. Brightest Position on Street](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002021-brightest-position-on-street)


**Solution:**

We scan the hamster string from left to right and greedily place a bucket to the right of an unfed hamster whenever possible; otherwise, we place it to the left. If neither adjacent position is available, feeding all hamsters is impossible. This greedy choice is optimal because a bucket on the right can also feed the next hamster two positions away.

## Approach

- Traverse the string from left to right.
- Skip any hamster that is already fed by a bucket on its left.
- For each unfed hamster, first try to place a bucket at `i + 1`, because that bucket may also feed the hamster at `i + 2`.
- If the right side is unavailable, try placing a bucket at `i - 1`.
- If neither side can hold a bucket, return `-1`.
- Count each bucket placed and return the total.

Let's implement this solution in PHP: **[2086. Minimum Number of Food Buckets to Feed the Hamsters](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002086-minimum-number-of-food-buckets-to-feed-the-hamsters/solution.php)**

```php
<?php
/**
 * @param String $hamsters
 * @return Integer
 */
function minimumBuckets(string $hamsters): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo minimumBuckets("H..H") . "\n";        // Output: 2
echo minimumBuckets(".H.H.") . "\n";       // Output: 1
echo minimumBuckets(".HHH.") . "\n";       // Output: -1
echo minimumBuckets("H") . "\n";           // Output: -1
echo minimumBuckets(".H.") . "\n";         // Output: 1
echo minimumBuckets("H.H") . "\n";         // Output: 1
echo minimumBuckets("HH.") . "\n";         // Output: -1
echo minimumBuckets(".HH") . "\n";         // Output: -1
echo minimumBuckets("H...H") . "\n";       // Output: 2
echo minimumBuckets("..H..") . "\n";       // Output: 1
echo minimumBuckets("H.H.H") . "\n";       // Output: 2
echo minimumBuckets("H.H.H.") . "\n";      // Output: 2
?>
```

## Explanation

- Use a copy of the string and mark placed buckets with `'B'`.
- When encountering `'H'`:
  - If the previous character is `'B'`, this hamster is already fed, so continue.
  - Otherwise, prefer placing a bucket on the right if `s[i + 1] == '.'`.
  - If not possible, place a bucket on the left if `s[i - 1] == '.'`.
  - If neither adjacent position is empty, this hamster cannot be fed, so return `-1`.
- Greedily placing buckets to the right is safe and minimizes the total number of buckets.

## Complexity Analysis

- **Time Complexity:** `O(n)`, where `n` is the length of `hamsters`. The string is scanned once.
- **Space Complexity:** `O(n)` because the implementation creates a copy of the input string and modifies it by marking buckets.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**