2053\. Kth Distinct String in an Array

**Difficulty:** Easy

**Topics:** `Mid Level`, `Array`, `Hash Table`, `String`, `Counting`, `Biweekly Contest 64`

A **distinct string** is a string that is present only **once** in an array.

Given an array of strings `arr`, and an integer `k`, return _the <code>k<sup>th</sup></code> **distinct string** present in `arr`_. If there are **fewer** than `k` distinct strings, return _an **empty string** `""`_.

**Note** that the strings are considered in the **order in which they appear** in the array.

**Example 1:**

- **Input:** arr = ["d","b","c","b","c","a"], k = 2
- **Output:** "a"
- **Explanation:**
  - The only distinct strings in arr are "d" and "a".
  - "d" appears 1<sup>st</sup>, so it is the 1<sup>st</sup> distinct string.
  - "a" appears 2<sup>nd</sup>, so it is the 2<sup>nd</sup> distinct string.
  - Since k == 2, "a" is returned.

**Example 2:**

- **Input:** arr = ["aaa","aa","a"], k = 1
- **Output:** "aaa"
- **Explanation:** All strings in arr are distinct, so the 1st string "aaa" is returned.

**Example 3:**

- **Input:** arr = ["a","b","a"], k = 3
- **Output:** ""
- **Explanation:** The only distinct string is "b". Since there are fewer than 3 distinct strings, we return an empty string "".

**Example 4:**

- **Input:** arr = ["a"], k = 1
- **Output:** "a"

**Example 5:**

- **Input:** arr = ["a","a","b","b"], k = 1
- **Output:** ""

**Example 6:**

- **Input:** arr = ["x","y","z"], k = 3
- **Output:** "z"

**Example 7:**

- **Input:** arr = ["a","b","c","a","b"], k = 1
- **Output:** "c"


**Constraints:**

- <code>1 <= k <= arr.length <= 1000</code>
- <code>1 <= arr[i].length <= 5</code>
- `arr[i]` consists of lowercase English letters.

**Hint:**

1. Try 'mapping' the strings to check if they are unique or not.



**Similar Questions:**

1. [2085. Count Common Words With One Occurrence](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002085-count-common-words-with-one-occurrence)


**Solution:**

We solve this problem by counting how many times each string appears, then scanning the original array in order to collect strings whose frequency is exactly `1`. We return the `k`-th such string, or `""` if fewer than `k` distinct strings exist.

## Approach

- Build a frequency map of all strings in `arr`.
- Traverse `arr` again in its original order.
- Whenever a string has frequency `1`, it is a distinct string.
- Keep track of distinct strings or count them until reaching the `k`-th one.
- If the `k`-th distinct string exists, return it; otherwise return `""`.

Let's implement this solution in PHP: **[2053. Kth Distinct String in an Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002053-kth-distinct-string-in-an-array/solution.php)**

```php
<?php
/**
 * @param String[] $arr
 * @param Integer $k
 * @return String
 */
function kthDistinct(array $arr, int $k): string
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}


// Test cases
echo kthDistinct(["d", "b", "c", "b", "c", "a"], 2) . "\n";             // Output: "a"
echo kthDistinct(["aaa", "aa", "a"], 1) . "\n";                         // Output: "aaa"
echo kthDistinct(["a", "b", "a"], 3) . "\n";                            // Output: ""
echo kthDistinct(["a"], 1) . "\n";                                      // Output: "a"
echo kthDistinct(["a", "a", "b", "b"], 1) . "\n";                       // Output: ""
echo kthDistinct(["x", "y", "z"], 3) . "\n";                            // Output: "z"
echo kthDistinct(["a", "b", "c", "a", "b"], 1) . "\n";                  // Output: "c"
?>
```

### Explanation:

- The first pass counts occurrences using a hash table:
  - `frequency[$string] = 1` for the first occurrence.
  - Increment the count for repeated occurrences.
- The second pass preserves the required order because it follows the original array order.
- Only strings with `frequency[$string] == 1` are considered distinct.
- The `k`-th distinct string is at index `k - 1` in the collected distinct list.
- If there are fewer than `k` distinct strings, the result is the empty string `""`.

## Complexity Analysis
- **Time Complexity:** `O(n)`, where `n` is the length of `arr`. We make two passes over the array.
- **Space Complexity:** `O(u)`, where `u` is the number of unique strings stored in the frequency map and distinct list.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. [Your support would mean a lot to me!](https://jackaltimer.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://www.buymeacoffee.com/assets/img/custom_images/orange_img.png" alt="Buy Me A Coffee" style="height: 41px !important;width: 174px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**