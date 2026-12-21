2060\. Check if an Original String Exists Given Two Encoded Strings

**Difficulty:** Hard

**Topics:** `Senior Staff`, `String`, `Dynamic Programming`, `Weekly Contest 265`

An original string, consisting of lowercase English letters, can be encoded by the following steps:

- Arbitrarily **split** it into a **sequence** of some number of **non-empty** substrings.
- Arbitrarily choose some elements (possibly none) of the sequence, and **replace** each with **its length** (as a numeric string).
- **Concatenate** the sequence as the encoded string.

For example, **one way** to encode an original string `"abcdefghijklmnop"` might be:

- Split it as a sequence: `["ab", "cdefghijklmn", "o", "p"]`.
- Choose the second and third elements to be replaced by their lengths, respectively. The sequence becomes `["ab", "12", "1", "p"]`.
- Concatenate the elements of the sequence to get the encoded string: `"ab121p"`.

Given two encoded strings `s1` and `s2`, consisting of lowercase English letters and digits `1-9` (inclusive), return _`true` if there exists an original string that could be encoded as **both** `s1` and `s2`. Otherwise, return `false`_.

**Note:** The test cases are generated such that the number of consecutive digits in `s1` and `s2` does not exceed `3`.

**Example 1:**

- **Input:** s1 = "internationalization", s2 = "i18n"
- **Output:** true
- **Explanation:** 
   - It is possible that "internationalization" was the original string.
       - "internationalization"
       - > Split:       ["internationalization"]
       - > Do not replace any element
       - > Concatenate:  "internationalization", which is s1.
   - "internationalization"
       - > Split:       ["i", "nternationalizatio", "n"]
       - > Replace:     ["i", "18",                 "n"]
       - > Concatenate:  "i18n", which is s2

**Example 2:**

- **Input:** s1 = "l123e", s2 = "44"
- **Output:** true
- **Explanation:** 
   - It is possible that "leetcode" was the original string.
       - "leetcode"
       - > Split:      ["l", "e", "et", "cod", "e"]
       - > Replace:    ["l", "1", "2",  "3",   "e"]
       - > Concatenate: "l123e", which is s1.
   - "leetcode"
       - > Split:      ["leet", "code"]
       - > Replace:    ["4",    "4"]
       - > Concatenate: "44", which is s2.

**Example 3:**

- **Input:** s1 = "a5b", s2 = "c5b"
- **Output:** false
- **Explanation:** 
   - It is impossible.
       - The original string encoded as s1 must start with the letter 'a'.
       - The original string encoded as s2 must start with the letter 'c'.

**Example 4:**

- **Input:** s1 = "abc", s2 = "abc"
- **Output:** true

**Example 5:**

- **Input:** s1 = "3", s2 = "3"
- **Output:** true

**Example 6:**

- **Input:** s1 = "3", s2 = "12"
- **Output:** true

**Example 7:**

- **Input:** s1 = "3", s2 = "4"
- **Output:** false

**Example 8:**

- **Input:** s1 = "a2c", s2 = "abc"
- **Output:** false

**Example 9:**

- **Input:** s1 = "a1c", s2 = "abc"
- **Output:** true

**Example 10:**

- **Input:** s1 = "12", s2 = "123"
- **Output:** false

**Example 11:**

- **Input:** s1 = "123", s2 = "6"
- **Output:** true

**Example 12:**

- **Input:** s1 = "a", s2 = "1"
- **Output:** true

**Example 13:**

- **Input:** s1 = "a", s2 = "2"
- **Output:** false

**Example 14:**

- **Input:** s1 = "a", s2 = "a"
- **Output:** true

**Example 15:**

- **Input:** s1 = "a", s2 = "b"
- **Output:** false

**Constraints:**

- `1 <= s1.length, s2.length <= 40`
- `s1` and `s2` consist of digits `1-9` (inclusive), and lowercase English letters only.
- The number of consecutive digits in `s1` and `s2` does not exceed `3`.


**Hint:**

1. For s1 and s2, divide each into a sequence of single alphabet strings and digital strings. The problem now becomes comparing if two sequences are equal.
2. A single alphabet string has no variation, but a digital string has variations. For example: "124" can be interpreted as 1+2+4, 12+4, 1+24, and 124 wildcard characters.
3. There are four kinds of comparisons: a single alphabet vs another; a single alphabet vs a number, a number vs a single alphabet, and a number vs another number. In the case of a number vs another (a single alphabet or a number), can you decrease the number by the min length of both?
4. There is a recurrence relation in the search which ends when either a single alphabet != another, or one sequence ran out, or both sequences ran out.


**Similar Questions:**

1. [408. Valid Word Abbreviation](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000408-valid-word-abbreviation)
2. [1662. Check If Two String Arrays are Equivalent](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001662-check-if-two-string-arrays-are-equivalent)


**Solution:**

We determine whether two encoded strings `s1` and `s2` can describe the same original string by parsing each into a sequence of literal letters and numeric wildcard tokens (where a run of digits can be split multiple ways, e.g. `"123"` → `1+2+3`, `1+23`, `12+3`, `123`), then running a memoized DFS that aligns the two sequences by tracking a single integer `diff` representing the net number of unmatched wildcard characters between the two encodings. Whenever `diff != 0`, we consume tokens from the shorter side to reduce it; when `diff == 0`, we compare token-by-token. This runs in polynomial time because `i`, `j`, and `diff` are all bounded by small constants (input length ≤ 40, digit-run ≤ 3, so max token value ≤ 999).

## Approach

- **Tokenize on the fly**: For each index that starts a digit run in `s1` or `s2`, precompute all valid numeric splits of up to 3 consecutive digits (`opts1`, `opts2`), each entry being `[nextIndex, numericValue]`. This mirrors the hint that `"124"` can mean `1+2+4`, `12+4`, `1+24`, or `124`.
- **Track a signed balance `diff`**: `diff > 0` means `s1` has that many unmatched wildcard characters waiting to be consumed by `s2`; `diff < 0` means `s2` has `-diff` pending; `diff == 0` means both sides are aligned.
- **Recursive alignment rules**:
  - If `diff > 0`, advance `s2` only: a literal letter decrements `diff` by 1 (it gets matched by `s1`'s wildcard); a numeric token subtracts its value from `diff` (with all split choices).
  - If `diff < 0`, symmetric: advance `s1` only, incrementing `diff`.
  - If `diff == 0`, process a token from `s1` first (numeric → push positive `diff`; literal → try to match against `s2`'s next token); if `s2`'s next token is numeric, push negative `diff`; if both are literals, they must be equal.
- **Base cases**: `(i == n && j == m)` succeeds only if `diff == 0`; if one side runs out while `diff != 0`, fail (the pending wildcards cannot be satisfied).
- **Memoize** by the key `"i:j:diff"` so each state is solved once.

Let's implement this solution in PHP: **[2060. Check if an Original String Exists Given Two Encoded Strings](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002060-check-if-an-original-string-exists-given-two-encoded-strings/solution.php)**

```php
<?php
/**
 * @param String $s1
 * @param String $s2
 * @return Boolean
 */
function possiblyEquals(string $s1, string $s2): bool
{
    $n = strlen($s1);
    $m = strlen($s2);

    // Precompute all possible ways to take a digit token starting at each index.
    // A run of digits can be split, e.g. "123" -> 1+2+3, 1+23, 12+3, 123.
    $opts1 = [];
    for ($i = 0; $i < $n; $i++) {
        $c = $s1[$i];
        if ($c >= '0' && $c <= '9') {
            $opts1[$i] = [];
            $num = 0;
            for ($k = 0; $k < 3 && $i + $k < $n; $k++) {
                $d = $s1[$i + $k];
                if ($d < '0' || $d > '9') {
                    break;
                }
                $num = $num * 10 + (int)$d;
                $opts1[$i][] = [$i + $k + 1, $num];
            }
        }
    }

    $opts2 = [];
    for ($i = 0; $i < $m; $i++) {
        $c = $s2[$i];
        if ($c >= '0' && $c <= '9') {
            $opts2[$i] = [];
            $num = 0;
            for ($k = 0; $k < 3 && $i + $k < $m; $k++) {
                $d = $s2[$i + $k];
                if ($d < '0' || $d > '9') {
                    break;
                }
                $num = $num * 10 + (int)$d;
                $opts2[$i][] = [$i + $k + 1, $num];
            }
        }
    }

    $memo = [];

    /**
     * diff > 0: s1 has diff unmatched wildcard characters remaining.
     * diff < 0: s2 has -diff unmatched wildcard characters remaining.
     * diff == 0: both encoded strings are aligned.
     */
    $dfs = function (int $i, int $j, int $diff) use (
        &$dfs, &$memo, $s1, $s2, $n, $m, $opts1, $opts2
    ): bool {
        if ($i === $n && $j === $m) {
            return $diff === 0;
        }

        $key = $i . ':' . $j . ':' . $diff;
        if (isset($memo[$key])) {
            return $memo[$key];
        }

        if ($diff > 0) {
            // s1 has pending wildcards; consume tokens from s2.
            if ($j === $m) {
                return $memo[$key] = false;
            }

            $c = $s2[$j];
            if ($c >= '0' && $c <= '9') {
                foreach ($opts2[$j] as [$nj, $num]) {
                    if ($dfs($i, $nj, $diff - $num)) {
                        return $memo[$key] = true;
                    }
                }
                return $memo[$key] = false;
            }

            // A literal character from s2 is matched by s1's wildcard.
            return $memo[$key] = $dfs($i, $j + 1, $diff - 1);
        }

        if ($diff < 0) {
            // s2 has pending wildcards; consume tokens from s1.
            if ($i === $n) {
                return $memo[$key] = false;
            }

            $c = $s1[$i];
            if ($c >= '0' && $c <= '9') {
                foreach ($opts1[$i] as [$ni, $num]) {
                    if ($dfs($ni, $j, $diff + $num)) {
                        return $memo[$key] = true;
                    }
                }
                return $memo[$key] = false;
            }

            // A literal character from s1 is matched by s2's wildcard.
            return $memo[$key] = $dfs($i + 1, $j, $diff + 1);
        }

        // diff == 0
        if ($i === $n || $j === $m) {
            return $memo[$key] = false;
        }

        $c1 = $s1[$i];
        if ($c1 >= '0' && $c1 <= '9') {
            foreach ($opts1[$i] as [$ni, $num]) {
                if ($dfs($ni, $j, $diff + $num)) {
                    return $memo[$key] = true;
                }
            }
            return $memo[$key] = false;
        }

        $c2 = $s2[$j];
        if ($c2 >= '0' && $c2 <= '9') {
            foreach ($opts2[$j] as [$nj, $num]) {
                if ($dfs($i, $nj, $diff - $num)) {
                    return $memo[$key] = true;
                }
            }
            return $memo[$key] = false;
        }

        // Both are literal characters; they must match.
        if ($c1 !== $c2) {
            return $memo[$key] = false;
        }

        return $memo[$key] = $dfs($i + 1, $j + 1, 0);
    };

    return $dfs(0, 0, 0);
}

// Test cases
echo possiblyEquals("internationalization", "i18n") .  "\n";                // Output: true
echo possiblyEquals("l123e", "44") .  "\n";                                 // Output: true
echo possiblyEquals("a5b", "c5b") .  "\n";                                  // Output: false
echo possiblyEquals("abc", "abc") .  "\n";                                  // Output: true
echo possiblyEquals("3", "3") .  "\n";                                      // Output: true
echo possiblyEquals("3", "12") .  "\n";                                     // Output: true
echo possiblyEquals("3", "4") .  "\n";                                      // Output: false
echo possiblyEquals("a2c", "abc") .  "\n";                                  // Output: false
echo possiblyEquals("a1c", "abc") .  "\n";                                  // Output: true
echo possiblyEquals("12", "123") .  "\n";                                   // Output: false
echo possiblyEquals("123", "6") .  "\n";                                    // Output: true
echo possiblyEquals("a", "1") .  "\n";                                      // Output: true
echo possiblyEquals("a", "2") .  "\n";                                      // Output: false
echo possiblyEquals("a", "a") .  "\n";                                      // Output: true
echo possiblyEquals("a", "b") .  "\n";                                      // Output: false
?>
```

## Explanation

- **Why `diff` suffices**: Any literal or digit token represents a contiguous block of characters in the original string. When one side emits a wildcard block of length `k` and the other side emits letters/numbers, the only thing that matters for future alignment is *how many characters of wildcard budget remain* — not which specific characters they were. So a single integer fully captures cross-side state.
- **Why splitting digits matters**: A digit run is ambiguous. Because a digit run can be split anywhere, one encoded string can match many original strings. Enumerating all splits at each digit index (capped at 3 digits per token by the problem guarantee) enumerates all interpretations.
- **Why it terminates**: Every recursive call strictly increases `i + j` (each call consumes at least one character from one of the strings). Memoization prevents recomputation of identical `(i, j, diff)` triples.
- **Why literal-vs-literal must match**: When both sides are aligned (`diff == 0`) and both emit letters, those letters land at the same position in the original string, so they must be identical; otherwise no common original exists.
- **Why the wildcard matching rule is safe**: When `diff > 0` and `s2` emits a letter, `s1`'s pending wildcard can always absorb one character; decrementing `diff` by 1 is exactly the "burn one unit of wildcard budget" step. When `s2` emits a number `v`, it contributes `v` characters to the original, all of which are absorbed by `s1`'s pending budget, hence `diff -= v`.
- **Edge case handling**: Starting with a number on both sides, running out with leftover `diff`, or mismatched leading letters are all handled by the base cases and the `diff`-based branches above.

## Complexity Analysis

- **Number of states**: `(n + 1) × (m + 1) × D`, where `D` is the range of `diff`. Since each numeric token is ≤ 999 (≤ 3 digits) and there are at most 40 tokens per side, `diff` is bounded by roughly `[-40000, 40000]`, but in practice the reachable range is far smaller; worst case `O(n · m · maxDiff)`.
- **Time per state**: `O(1)` literal transition, or up to `3` numeric-split transitions per digit start → `O(1)` amortized.
- **Total time**: `O(n · m · maxDiff)` ≈ `O(n · m · 1000 · max(n, m))` in the loose bound, comfortably within limits for `n, m ≤ 40`.
- **Space**: `O(n · m · maxDiff)` for the memo table, plus `O(n + m)` for the precomputed `opts` arrays.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**