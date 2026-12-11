3983\. Subsequence After One Replacement

**Difficulty:** Medium

**Topics:** `Staff`, `Two Pointers`, `String`, `Weekly Contest 509`

You are given two strings `s` and `t` consisting of lowercase English letters.

You may choose **at most** one index in `s` and replace the character at that index with any lowercase English letter.

Return `true` if it is possible to make `s` a **subsequence[^1]** of `t`; otherwise, return `false`.

[^1]: **Subsequence:** A **subsequence** is a string that can be derived from another string by deleting some or no characters without changing the order of the remaining characters.

**Example 1:**

- **Input:** s = "cat", t = "chat"
- **Output:** true
- **Explanation:**
  - Replace `s[1]` from `'a'` to `'h'`. The resulting string is `"cht"`.
  - `"cht"` is a subsequence of `"chat"` because we can match `'c'`, `'h'`, and `'t'` in order.


**Example 2:**

- **Input:** s = "plane", t = "apple"
- **Output:** false
- **Explanation:**
  - The characters `'p'`, `'l'`, and `'e'` can be matched in `t`, but the remaining characters cannot be matched while preserving the required order.
  - Even after replacing any one character in `s`, it is impossible to make `s` a subsequence of `t`
    

**Example 3:**
- **Input:** s = "a", t = "a"
- **Output:** true

**Example 4:**
- **Input:** s = "a", t = "b"
- **Output:** true

**Example 5:**
- **Input:** s = "abc", t = "abc"
- **Output:** true

**Example 6:**
- **Input:** s = "abc", t = "ab"
- **Output:** false

**Example 7:**
- **Input:** s = "abc", t = "axbxc"
- **Output:** true

**Example 8:**
- **Input:** s = "xyz", t = "xaybzc"
- **Output:** true

**Example 9:**
- **Input:** s = "aaa", t = "aaaa"
- **Output:** true

**Example 10:**
- **Input:** s = "zzz", t = "abc"
- **Output:** false

**Example 11:**
- **Input:** s = "ab", t = "ba"
- **Output:** false

**Example 12:**
- **Input:** s = "ab", t = "acb"
- **Output:** true

**Example 13:**
- **Input:** s = "abcde", t = "aebcdf"
- **Output:** true

**Example 14:**
- **Input:** s = "xyz", t = "xy"
- **Output:** false

**Example 15:**
- **Input:** s = "kitten", t = "sitting"
- **Output:** true


**Constraints:**

- `1 <= s.length, t.length <= 10⁵`
- `s` and `t` consist only of lowercase English letters.


**Hint:**

1. If `s.length > t.length`, the answer is `false`.
2. First check whether `s` is already a subsequence of `t`.
3. For each index `i` in `s`, compute the earliest position in `t` after matching `s[0..i-1]`, and the latest position in `t` before matching `s[i+1..s.length - 1]`.
4. Try each index `i` of `s` as the character to replace. The characters before `i` and after `i` must still be matchable in order inside `t`, with at least one unused position between them for the replaced character.


**Solution:**

We use a **bidirectional greedy matching** strategy. First, we precompute how far the prefix of `s` can match into `t` from the left (`pre[i]`), and how far the suffix of `s` can match into `t` from the right (`suf[i]`). Then, for each index `i` in `s`, we check whether there is at least one **free slot** in `t` strictly between where the prefix `s[0..i-1]` ends and where the suffix `s[i+1..n-1]` begins. If such a gap exists, we can place the single replaced character at index `i` inside that gap, making `s` a subsequence of `t`.

## Approach

- **Early length check:** If `s.length > t.length`, return `false` — replacement cannot change the length of `s`.
- **Prefix scan (`pre` array):**
  - `pre[i]` = earliest index in `t` where `s[0..i-1]` can be matched as a subsequence.
  - `pre[0] = -1` (nothing matched yet).
  - Scan forward through `t` greedily for each character of `s`.
- **Suffix scan (`suf` array):**
  - `suf[i]` = latest index in `t` where `s[i..n-1]` can be matched as a subsequence.
  - `suf[n] = m` (nothing matched yet).
  - Scan backward through `t` greedily for each character of `s`.
- **Check each replacement position `i`:**
  - A replacement at index `i` is feasible only if the prefix `s[0..i-1]` is matchable (`pre[i] != INF`) and the suffix `s[i+1..n-1]` is matchable (`suf[i+1] != -1`).
  - We need at least one unused index `p` in `t` such that `pre[i] < p < suf[i+1]`.
  - This reduces to the simple test: `pre[i] + 1 < suf[i+1]`.
- **Return `true`** as soon as any `i` satisfies the gap condition; otherwise `false`.

Let's implement this solution in PHP: **[3983. Subsequence After One Replacement](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003983-subsequence-after-one-replacement/solution.php)**

```php
<?php
/**
 * @param String $s
 * @param String $t
 * @return Boolean
 */
function canMakeSubsequence(string $s, string $t): bool
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo var_export(canMakeSubsequence("cat",   "chat"),   true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("plane", "apple"),  true) . "\n";  // Output: false
echo var_export(canMakeSubsequence("a",     "a"),      true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("a",     "b"),      true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("abc",   "abc"),    true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("abc",   "ab"),     true) . "\n";  // Output: false
echo var_export(canMakeSubsequence("abc",   "axbxc"),  true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("xyz",   "xaybzc"), true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("aaa",   "aaaa"),   true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("zzz",   "abc"),    true) . "\n";  // Output: false
echo var_export(canMakeSubsequence("ab",    "ba"),     true) . "\n";  // Output: false
echo var_export(canMakeSubsequence("ab",    "acb"),    true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("abcde", "aebcdf"), true) . "\n";  // Output: true
echo var_export(canMakeSubsequence("xyz",   "xy"),     true) . "\n";  // Output: false
echo var_export(canMakeSubsequence("kitten","sitten"), true) . "\n";  // Output: true
?>
```

## Explanation

- **Why prefix and suffix arrays?**
  - Matching `s` as a subsequence of `t` is a "sandwich" problem: the prefix must fit *before* index `i`, the suffix must fit *after* index `i`, and the replacement character must fit *between* them.
  - Greedily matching the prefix as early as possible and the suffix as late as possible leaves the **maximum possible gap** for the replaced character — so if a valid placement exists, this gap test will find it.

- **Why does `pre[i] + 1 < suf[i+1]` work?**
  - `pre[i]` is the last used index of `t` by the prefix `s[0..i-1]`.
  - `suf[i+1]` is the first used index of `t` by the suffix `s[i+1..n-1]`.
  - The replaced character at `s[i]` needs a position `p` strictly between them.
  - At least one integer exists in `(pre[i], suf[i+1])` iff `pre[i] + 1 < suf[i+1]`.
  - Since we can replace `s[i]` with **any** lowercase letter, the character present at `t[p]` can always be used — so no character comparison is needed here.

- **Why does this cover "at most one" replacement?**
  - If `s` is already a subsequence of `t`, then for `i = n-1` the gap condition still holds (there is always space after matching the prefix `s[0..n-2]`), so the function returns `true`. No replacement is actually forced — the check simply confirms a valid slot exists.

- **Why is the length check necessary?**
  - Replacing a character preserves `s.length`. A subsequence of `t` cannot be longer than `t`, so if `s` is longer, it's impossible.

- **Boundary handling with `INF` and `-1`:**
  - If `pre[i] == INF`, the prefix `s[0..i-1]` cannot be matched at all → skip.
  - If `suf[i+1] == -1`, the suffix `s[i+1..n-1]` cannot be matched at all → skip.
  - Only positions where both halves are individually matchable are candidates.

## Complexity Analysis

- **Time Complexity:** `O(n + m)` — three linear scans (one for `pre`, one for `suf`, one for the final check). Each scan uses at most two pointers moving monotonically.
- **Space Complexity:** `O(n)` — two arrays `pre` and `suf` of size `n + 1` each.
- **Constants:** `INF = m + 1` is safe as a sentinel because valid indices of `t` lie in `[0, m-1]`.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**