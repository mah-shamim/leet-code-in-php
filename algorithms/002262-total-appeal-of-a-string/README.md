2262\. Total Appeal of A String

**Difficulty:** Hard

**Topics:** `Senior Staff`, `Hash Table`, `String`, `Dynamic Programming`, `Weekly Contest 291`

The **appeal** of a string is the number of **distinct** characters found in the string.

- For example, the appeal of `"abbca"` is `3` because it has `3` distinct characters: `'a'`, `'b'`, and `'c'`.

Given a string `s`, return _the **total appeal of all of its substrings**_.

A **substring** is a contiguous sequence of characters within a string.

**Example 1:**

- **Input:** s = "abbca"
- **Output:** 28
- **Explanation:** 
    - The following are the substrings of "abbca":
         - Substrings of length 1: "a", "b", "b", "c", "a" have an appeal of 1, 1, 1, 1, and 1 respectively. The sum is 5.
         - Substrings of length 2: "ab", "bb", "bc", "ca" have an appeal of 2, 1, 2, and 2 respectively. The sum is 7.
         - Substrings of length 3: "abb", "bbc", "bca" have an appeal of 2, 2, and 3 respectively. The sum is 7.
         - Substrings of length 4: "abbc", "bbca" have an appeal of 3 and 3 respectively. The sum is 6.
         - Substrings of length 5: "abbca" has an appeal of 3. The sum is 3.
    - The total sum is 5 + 7 + 7 + 6 + 3 = 28.

**Example 2:**

- **Input:** s = "code"
- **Output:** 20
- **Explanation:** 
    - The following are the substrings of "code":
         - Substrings of length 1: "c", "o", "d", "e" have an appeal of 1, 1, 1, and 1 respectively. The sum is 4.
         - Substrings of length 2: "co", "od", "de" have an appeal of 2, 2, and 2 respectively. The sum is 6.
         - Substrings of length 3: "cod", "ode" have an appeal of 3 and 3 respectively. The sum is 6.
         - Substrings of length 4: "code" has an appeal of 4. The sum is 4.
    - The total sum is 4 + 6 + 6 + 4 = 20.

**Example 3:**

- **Input:** s = "a"
- **Output:** 1

**Example 4:**

- **Input:** s = "aa"
- **Output:** 3

**Example 5:**

- **Input:** s = "ab"
- **Output:** 4

**Example 6:**

- **Input:** s = "abc"
- **Output:** 10

**Example 7:**

- **Input:** s = "aba"
- **Output:** 9

**Example 8:**

- **Input:** s = "aaaaa"
- **Output:** 15

**Example 9:**

- **Input:** s = "abcdefghijklmnopqrstuvwxyz"
- **Output:** 3276

**Constraints:**

- `1 <= s.length <= 10⁵`
- `s` consists of lowercase English letters.


**Hint:**

1. Consider the set of substrings that end at a certain index i. Then, consider a specific alphabetic character. How do you count the number of substrings ending at index i that contain that character?
2. The number of substrings that contain the alphabetic character is equivalent to 1 plus the index of the last occurrence of the character before index i + 1.
3. The total appeal of all substrings ending at index i is the total sum of the number of substrings that contain each alphabetic character.
4. To find the total appeal of all substrings, we simply sum up the total appeal for each index.


**Similar Questions:**

1. [828. Count Unique Characters of All Substrings of a Given String](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000828-count-unique-characters-of-all-substrings-of-a-given-string)
2. [2062. Count Vowel Substrings of a String](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002062-count-vowel-substrings-of-a-string)
3. [2063. Vowels of All Substrings](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002063-vowels-of-all-substrings)
4. [3134. Find the Median of the Uniqueness Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003134-find-the-median-of-the-uniqueness-array)


**Solution:**

We solve the problem in one pass using dynamic programming with a last-occurrence table. For each index, we maintain the total appeal of all substrings ending at that index, update it using the previous occurrence of the current character, and add it to the global answer.

## Approach

- Maintain `$last[26]`, initialized to `-1`, storing the last index where each lowercase letter appeared.
- Maintain `$runningAppeal`, the sum of appeals of all substrings ending at the current index.
- For each character `s[i]`:
  - Find its alphabet index.
  - Update `$runningAppeal += i - $last[$idx]`.
  - Set `$last[$idx] = i`.
  - Add `$runningAppeal` to `$totalAppeal`.
- Return `$totalAppeal`.

Let's implement this solution in PHP: **[2262. Total Appeal of A String](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002262-total-appeal-of-a-string/solution.php)**

```php
<?php
/**
 * @param String $s
 * @return Integer
 */
function appealSum(string $s): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo appealSum("abbca") . "\n";                          // Output: 28
echo appealSum("code") . "\n";                           // Output: 20
echo appealSum("a") . "\n";                              // Output: 1
echo appealSum("aa") . "\n";                             // Output: 3
echo appealSum("ab") . "\n";                             // Output: 4
echo appealSum("abc") . "\n";                            // Output: 10
echo appealSum("aba") . "\n";                            // Output: 9
echo appealSum("aaaaa") . "\n";                          // Output: 15
echo appealSum("abcdefghijklmnopqrstuvwxyz") . "\n";     // Output: 3276
?>
```

## Explanation

- For substrings ending at index `i`, a character contributes to the appeal if it appears in the substring.
- If a character’s last occurrence is at index `L`, then exactly `L + 1` substrings ending at `i` contain that character, because the substring can start at any index from `0` through `L`.
- When `s[i]` is processed, its last occurrence changes from `L` to `i`, so its contribution increases by:
  - `(i + 1) - (L + 1) = i - L`
- Other characters’ contributions do not change because their last occurrence positions remain the same.
- Therefore, `$runningAppeal` becomes the total appeal of all substrings ending at `i`.
- Summing `$runningAppeal` over every index gives the total appeal of all substrings.
- Example for `"abbca"`: running appeal values are `1, 3, 4, 8, 12`, and their sum is `28`.

## Complexity Analysis

- **Time Complexity:** `O(n)`, where `n` is the length of `s`. Each character is processed once.
- **Space Complexity:** `O(1)`, because the `$last` array has a fixed size of `26`.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**