1844\. Replace All Digits with Characters

**Difficulty:** Easy

**Topics:** `Mid Level`, `String`, `Biweekly Contest 51`

You are given a **0-indexed** string `s` that has lowercase English letters in its **even** indices and digits in its **odd** indices.

You must perform an operation `shift(c, x)`, where `c` is a character and `x` is a digit, that returns the `xᵗʰ` character after `c`.

- For example, `shift('a', 5) = 'f'` and `shift('x', 0) = 'x'`.

For every **odd** index `i`, you want to replace the digit `s[i]` with the result of the `shift(s[i-1], s[i])` operation.

Return _`s` after replacing all digits. It is **guaranteed** that `shift(s[i-1], s[i])` will never exceed `'z'`_.

**Note** that `shift(c, x)` is **not** a preloaded function, but an _operation to be implemented_ as part of the solution.

**Example 1:**

- **Input:** s = "a1c1e1"
- **Output:** "abcdef"
- **Explanation:** 
    - The digits are replaced as follows:
         - s[1] -> shift('a',1) = 'b'
         - s[3] -> shift('c',1) = 'd'
         - s[5] -> shift('e',1) = 'f'

**Example 2:**

- **Input:** s = "a1b2c3d4e"
- **Output:** "abbdcfdhe"
- **Explanation:** 
    - The digits are replaced as follows:
         - s[1] -> shift('a',1) = 'b'
         - s[3] -> shift('b',2) = 'd'
         - s[5] -> shift('c',3) = 'f'
         - s[7] -> shift('d',4) = 'h'

**Example 3:**

- **Input:** s = "a0"
- **Output:** "aa"

**Example 4:**

- **Input:** s = "z0"
- **Output:** "zz"

**Example 5:**

- **Input:** s = "a9"
- **Output:** "aj"

**Example 6:**

- **Input:** s = "m5"
- **Output:** "mr"

**Example 7:**

- **Input:** s = "a"
- **Output:** "a"

**Example 8:**

- **Input:** s = "x0y1"
- **Output:** "xxyz"

**Constraints:**

- `1 <= s.length <= 100`
- `s` consists only of lowercase English letters and digits.
- `shift(s[i-1], s[i]) <= 'z'` for all **odd** indices `i`.


**Hint:**

1. We just need to replace every even positioned character with the character `s[i]` positions ahead of the character preceding it
2. Get the position of the preceeding character in alphabet then advance it `s[i]` positions and get the character at that position


**Similar Questions:**

1. [848. Shifting Letters](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000848-shifting-letters)


**Solution:**

We solve this by scanning the string and replacing every digit at an odd index with the character obtained by shifting the preceding letter forward by that digit. Since even indices already contain letters and the shift is guaranteed not to exceed `'z'`, a single left-to-right pass is sufficient.

## Approach

- Traverse the string using a loop starting at index `1` and incrementing by `2`.
- For each odd index `i`, read the digit character `s[i]`.
- Convert that digit to an integer using `intval()`.
- Compute the shifted character using ASCII values: `ord(s[i - 1]) + digit`.
- Replace `s[i]` with the resulting character using `chr(...)`.
- Return the modified string.

Let's implement this solution in PHP: **[1844. Replace All Digits with Characters](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001844-replace-all-digits-with-characters/solution.php)**

```php
<?php
/**
 * @param String $s
 * @return String
 */
function replaceDigits(string $s): string
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo replaceDigits("a1c1e1");           //Output: abcdef
echo replaceDigits("a1b2c3d4e");        //Output: abbdcfdhe
echo replaceDigits("a0");               //Output: aa
echo replaceDigits("z0");               //Output: zz
echo replaceDigits("a9");               //Output: aj
echo replaceDigits("m5");               //Output: mr
echo replaceDigits("a");                //Output: a
echo replaceDigits("x0y1");             //Output: xxyz
?>
```

## Explanation

- At every odd index `i`, `s[i - 1]` is guaranteed to be a lowercase English letter because even indices contain letters.
- The operation `shift(c, x)` is equivalent to moving `x` positions forward in the alphabet.
- Using ASCII codes, this becomes: `chr(ord(c) + x)`.
- The problem guarantees that the shifted character never exceeds `'z'`, so no wrapping or boundary check is needed.
- The string can be modified in place, so no additional data structure is required.

## Complexity Analysis

- **Time Complexity:** `O(n)`, where `n` is the length of the string. We visit only the odd indices, which is about `n / 2`, so the overall time is linear.
- **Space Complexity:** `O(1)` auxiliary space. The input string is modified directly; if counting the returned output string, it uses `O(n)` space.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**