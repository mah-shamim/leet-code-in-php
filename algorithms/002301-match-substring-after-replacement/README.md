2301\. Match Substring After Replacement

**Difficulty:** Hard

**Topics:** `Senior Staff`, `Array`, `Hash Table`, `String`, `String Matching`, `Biweekly Contest 80`

You are given two strings `s` and `sub`. You are also given a 2D character array `mappings` where `mappings[i] = [oldi, newi]` indicates that you may perform the following operation **any** number of times:

- **Replace** a character `oldᵢ` of `sub` with `newᵢ`.

Each character in `sub` **cannot** be replaced more than once.

Return _`true` if it is possible to make `sub` a substring of `s` by replacing zero or more characters according to `mappings`_. Otherwise, return _`false`_.

A **substring** is a contiguous non-empty sequence of characters within a string.

**Example 1:**

- **Input:** s = "fool3e7bar", sub = "leet", mappings = [["e","3"],["t","7"],["t","8"]]
- **Output:** true
- **Explanation:** 
  - Replace the first 'e' in sub with '3' and 't' in sub with '7'.
  - Now sub = "l3e7" is a substring of s, so we return true.

**Example 2:**

- **Input:** s = "fooleetbar", sub = "f00l", mappings = [["o","0"]]
- **Output:** false
- **Explanation:** 
  - The string "f00l" is not a substring of s and no replacements can be made.
  - Note that we cannot replace '0' with 'o'.

**Example 3:**

- **Input:** s = "Fool33tbaR", sub = "leetd", mappings = [["e","3"],["t","7"],["t","8"],["d","b"],["p","b"]]
- **Output:** true
- **Explanation:** 
  - Replace the first and second 'e' in sub with '3' and 'd' in sub with 'b'.
  - Now sub = "l33tb" is a substring of s, so we return true.

**Constraints:**

- `1 <= sub.length <= s.length <= 5000`
- `0 <= mappings.length <= 1000`
- `mappings[i].length == 2`
- `oldᵢ != newᵢ`
- `s` and `sub` consist of uppercase and lowercase English letters and digits.
- `oldᵢ` and `newᵢ` are either uppercase or lowercase English letters or digits.


**Hint:**

1. Enumerate all substrings of s with the same length as sub, and compare each substring to sub for equality.
2. How can you quickly tell if a character of s can result from replacing the corresponding character in sub?


**Similar Questions:**

1. [211. Design Add and Search Words Data Structure](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000211-design-add-and-search-words-data-structure)
2. [3036. Number of Subarrays That Match a Pattern II](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003036-number-of-subarrays-that-match-a-pattern-ii)


**Solution:**

We are given two strings `s` and `sub` along with replacement `mappings`. We need to determine if `sub` can be transformed (each character replaced at most once) into a substring of `s`. Our solution precomputes all valid single-step replacements into a 2D boolean lookup table, then slides a window of length `len(sub)` across `s`, checking each alignment character-by-character against `sub` using the lookup table.

## Approach

- **Edge case guard:** If `len(sub) > len(s)`, immediately return `false` since no window can fit.
- **Build a fast lookup table:** Convert `mappings` into a 2D hash `allowed[old][new] = true`, using the ASCII codes as keys. This makes each replacement check O(1).
- **Slide a window:** Iterate over every possible start index of a substring of `s` with the same length as `sub` (from `0` to `n - m`).
- **Per-window comparison:** For each alignment, compare `s[start + i]` with `sub[i]` character by character.
  - If characters match → OK, continue.
  - If they differ → check `allowed[subChar][sChar]`; if not set, this window fails.
- **Early exit:** Return `true` as soon as any window fully matches; return `false` if all windows fail.

Let's implement this solution in PHP: **[2301. Match Substring After Replacement](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002301-match-substring-after-replacement/solution.php)**

```php
<?php
/**
 * @param String $s
 * @param String $sub
 * @param String[][] $mappings
 * @return Boolean
 */
function matchReplacement(string $s, string $sub, array $mappings): bool
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo processQueries("fool3e7bar", "leet", [["e","3"],["t","7"],["t","8"]]) .  "\n"; // Output: true
echo processQueries("fooleetbar", "f00l", [["o","0"]]) .  "\n"; // Output: false
echo processQueries("Fool33tbaR", "leetd", [["e","3"],["t","7"],["t","8"],["d","b"],["p","b"]]) .  "\n"; // Output: true
?>
```

## Explanation

- **Why precompute `allowed`?** A naive approach would search `mappings` for every mismatched character, giving O(m × mappings) per window. Using a hash keyed by ASCII ordinals reduces this to O(1) per comparison.
- **Direction of mapping matters:** We need `subChar → sChar` (not `sChar → subChar`) because we are allowed to change characters of `sub`, not of `s`. This is why we index `allowed[$subChar][$sChar]`.
- **Zero or more replacements:** By treating exact matches as `continue` (a valid "zero replacements" case), we naturally support both zero and multiple replacements per window.
- **"Cannot be replaced more than once":** Since each `sub` position is checked at most once per window and a direct replacement suffices, we never chain replacements — which is exactly what the problem requires.
- **Handling characters like '0' vs 'o':** Example 2 fails because `mappings = [["o","0"]]` allows `o → 0`, but we cannot go backwards (`0 → o`), so `"f00l"` cannot be produced from `"fooleetbar"`. Our directional lookup correctly handles this.

## Complexity Analysis

- **Time Complexity:** `O((n − m + 1) × m + k)` where `n = len(s)`, `m = len(sub)`, `k = len(mappings)`. Building the table is `O(k)`. Sliding over `n − m + 1` windows, each with an `m`-length comparison, gives `O((n − m + 1) · m)`. In the worst case this is `O(n · m)` ≤ `O(5000 × 5000) = O(25,000,000)`, well within limits.
- **Space Complexity:** `O(k)` for the `allowed` hash (at most one entry per unique mapping), plus `O(1)` auxiliary per window. Overall `O(k)`.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**