3545\. Minimum Deletions for At Most K Distinct Characters

**Difficulty:** Easy

**Topics:** `Mid Level`, `Hash Table`, `String`, `Greedy`, `Sorting`, `Counting`, `Weekly Contest 449`

You are given a string `s` consisting of lowercase English letters, and an integer `k`.

Your task is to delete some (possibly none) of the characters in the string so that the number of **distinct** characters in the resulting string is **at most** `k`.

Return the **minimum** number of deletions required to achieve this.

**Example 1:**

- **Input:** s = "abc", k = 2
- **Output:** 1
- **Explanation:**
  - `s` has three distinct characters: `'a'`, `'b'` and `'c'`, each with a frequency of 1.
  - Since we can have at most `k = 2` distinct characters, remove all occurrences of any one character from the string.
  - For example, removing all occurrences of `'c'` results in at most `k` distinct characters. Thus, the answer is 1.


**Example 2:**

- **Input:** s = "aabb", k = 2
- **Output:** 0
- **Explanation:**
  - `s` has two distinct characters (`'a'` and `'b'`) with frequencies of 2 and 2, respectively.
  - Since we can have at most `k = 2` distinct characters, no deletions are required. Thus, the answer is 0.


**Example 3:**

- **Input:** s = "yyyzz", k = 1
- **Output:** 2
- **Explanation:**
  - `s` has two distinct characters (`'y'` and `'z'`) with frequencies of 3 and 2, respectively.
  - Since we can have at most `k = 1` distinct character, remove all occurrences of any one character from the string.
  - Removing all `'z'` results in at most `k` distinct characters. Thus, the answer is 2.


**Example 4:**

- **Input:** s = "aaaa", k = 1
- **Output:** 0


**Example 5:**

- **Input:** s = "abcdef", k = 3
- **Output:** 3


**Example 6:**

- **Input:** s = "aabbbcc", k = 2
- **Output:** 2


**Example 7:**

- **Input:** s = "zzzz", k = 16
- **Output:** 0


**Example 8:**

- **Input:** s = "ab", k = 1
- **Output:** 1


**Constraints:**

- `1 <= s.length <= 16`
- `1 <= k <= 16`
- `s` consists only of lowercase English letters.


**Hint:**

1. Compute the frequency of each character in `s` and collect these into a list `counts`.
2. Sort `counts` in ascending order.
3. Let `d` = (number of distinct characters) – `k`. If `d <= 0`, return 0.
4. Otherwise, the minimum deletions is the sum of the first `d` entries in `counts` (removing the `d` least-frequent characters).


**Solution:**

We count the frequency of each distinct character in `s`, determine how many distinct characters must be removed (`distinct - k`), and greedily delete the least-frequent characters first. This minimizes the total number of deletions because removing a character entirely removes one distinct character, and choosing the smallest frequencies costs the least.

## Approach

- Count the frequency of every character present in `s`.
- Let `distinct` be the number of different characters.
- If `distinct <= k`, return `0` because no deletions are needed.
- Otherwise, compute `toRemove = distinct - k`.
- Sort the character frequencies in ascending order.
- Sum the first `toRemove` frequencies; these are the least-frequent characters to remove completely.
- Return that sum as the minimum number of deletions.

Let's implement this solution in PHP: **[3545. Minimum Deletions for At Most K Distinct Characters](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003545-minimum-deletions-for-at-most-k-distinct-characters/solution.php)**

```php
<?php
/**
 * @param String $s
 * @param Integer $k
 * @return Integer
 */
function minDeletion(string $s, int $k): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo minDeletion("abc", 2) .  "\n";                 // Output: 1
echo minDeletion("aabb", 2) .  "\n";                // Output: 0
echo minDeletion("yyyzz", 1) .  "\n";               // Output: 2
echo minDeletion("aaaa", 1) .  "\n";                // Output: 0
echo minDeletion("abcdef", 3) .  "\n";              // Output: 3
echo minDeletion("aabbbcc", 2) .  "\n";             // Output: 2
echo minDeletion("zzzz", 16) .  "\n";               // Output: 0
echo minDeletion("ab", 1) .  "\n";                  // Output: 1
?>
```

## Explanation

- A character only stops being “distinct” after all of its occurrences are deleted.
- Therefore, to reduce the number of distinct characters by `toRemove`, we must fully remove `toRemove` characters.
- To minimize deletions, we should remove the characters with the smallest frequencies.
- Sorting the frequency list lets us directly pick those smallest counts.
- If `k` is already at least the number of distinct characters, the answer is `0`.

## Complexity Analysis

- **Time Complexity:** `O(n + d log d)`, where `n = |s|` and `d` is the number of distinct characters. `d <= 26` for lowercase English letters.
- **Space Complexity:** `O(d)` for storing character frequencies.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**