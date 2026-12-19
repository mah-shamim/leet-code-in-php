1961\. Check If String Is a Prefix of Array

**Difficulty:** Easy

**Topics:** `Mid Level`, `Array`, `Two Pointers`, `String`, `Weekly Contest 253`

Given a string `s` and an array of strings `words`, determine whether `s` is a **prefix string** of `words`.

A string `s` is a **prefix string** of `words` if `s` can be made by concatenating the first `k` strings in `words` for some **positive** `k` no larger than `words.length`.

Return _`true` if `s` is a **prefix string** of `words`, or `false` otherwise_.

**Example 1:**

- **Input:** s = "iloveleetcode", words = ["i","love","leetcode","apples"]
- **Output:** true
- **Explanation:** s can be made by concatenating "i", "love", and "leetcode" together.

**Example 2:**

- **Input:** s = "iloveleetcode", words = ["apples","i","love","leetcode"]
- **Output:** false
- **Explanation:** It is impossible to make s using a prefix of arr.

**Example 3:**

- **Input:** s = "a", words = ["a"]
- **Output:** true

**Example 4:**

- **Input:** s = "ab", words = ["a","b"]
- **Output:** true

**Example 5:**

- **Input:** s = "abc", words = ["ab","c"]
- **Output:** true

**Example 6:**

- **Input:** s = "abcd", words = ["ab","cd","e"]
- **Output:** true

**Example 7:**

- **Input:** s = "abc", words = ["ab","cd"]
- **Output:** false

**Example 8:**

- **Input:** s = "a", words = ["ab"]
- **Output:** false

**Example 9:**

- **Input:** s = "aba", words = ["ab","a"]
- **Output:** true

**Example 10:**

- **Input:** s = "ab", words = ["a","bc"]
- **Output:** false

**Constraints:**

- `1 <= words.length <= 100`
- `1 <= words[i].length <= 20`
- `1 <= s.length <= 1000`
- `words[i]` and `s` consist of only lowercase English letters.


**Hint:**

1. There are only words.length prefix strings.
2. Create all of them and see if s is one of them.


**Similar Questions:**

1. [2255. Count Prefixes of a Given String](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002255-count-prefixes-of-a-given-string)


**Solution:**

We can solve this by scanning `s` character-by-character while consuming whole words from `words` in order. The key condition is that `s` must end exactly at a word boundary.

## Approach

- Keep a pointer `i` for the current position in `s`.
- Iterate through each `word` in `words`.
- Compare every character of `word` with `s[$i]`.
- If a mismatch occurs, or `i` reaches the end of `s` before finishing the current word, return `false`.
- After fully consuming a word, if `i === strlen($s)`, return `true`.
- If all words are processed without `s` being fully matched, return `false`.

Let's implement this solution in PHP: **[1961. Check If String Is a Prefix of Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001961-check-if-string-is-a-prefix-of-array/solution.php)**

```php
<?php
/**
 * @param String $s
 * @param String[] $words
 * @return Boolean
 */
function isPrefixString(string $s, array $words): bool
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases

echo (isPrefixString("iloveleetcode", ["i","love","leetcode","apples"]) ? "true" : "false") . "\n";          // Output: true
echo (isPrefixString("iloveleetcode", ["apples","i","love","leetcode"]) ? "true" : "false") . "\n";          // Output: false
echo (isPrefixString("a", ["a"]) ? "true" : "false") . "\n";                                                 // Output: true
echo (isPrefixString("ab", ["a","b"]) ? "true" : "false") . "\n";                                            // Output: true
echo (isPrefixString("abc", ["ab","c"]) ? "true" : "false") . "\n";                                          // Output: true
echo (isPrefixString("abcd", ["ab","cd","e"]) ? "true" : "false") . "\n";                                    // Output: true
echo (isPrefixString("abc", ["ab","cd"]) ? "true" : "false") . "\n";                                         // Output: false
echo (isPrefixString("a", ["ab"]) ? "true" : "false") . "\n";                                                // Output: false
echo (isPrefixString("aba", ["ab","a"]) ? "true" : "false") . "\n";                                          // Output: true
echo (isPrefixString("ab", ["a","bc"]) ? "true" : "false") . "\n";                                           // Output: false
?>
```

## Explanation

- The loop over `words` enforces that only a **prefix** of `words` can be used.
- The inner loop verifies that each word contributes exactly the next characters of `s`.
- Returning `true` only after a complete word ensures `s` is not split in the middle of a word.
- Returning `false` on mismatch or premature end correctly rejects invalid prefix constructions.
- The provided PHP implementation follows this logic and is correct for the given constraints.

## Complexity Analysis

- **Time Complexity:** `O(M)`, where `M` is the total number of characters examined from `words`. Worst case is `O(sum of lengths of words)`, bounded by `100 * 20 = 2000`.
- **Space Complexity:** `O(1)`, since only a few integer variables are used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**