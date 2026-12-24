319\. Bulb Switcher

**Difficulty:** Medium

**Topics:** `Math`, `Brainteaser`

There are `n` bulbs that are initially off. You first turn on all the bulbs, then you turn off every second bulb.

On the third round, you toggle every third bulb (turning on if it's off or turning off if it's on). For the `iᵗʰ` round, you toggle every `i` bulb. For the `nᵗʰ` round, you only toggle the last bulb.

Return _the number of bulbs that are on after `n` rounds_.

**Example 1:**

![bulb](https://assets.leetcode.com/uploads/2020/11/05/bulb.jpg)

- **Input:** n = 3
- **Output:** 1
- **Explanation:** 
    - At first, the three bulbs are [off, off, off].
    - After the first round, the three bulbs are [on, on, on].
    - After the second round, the three bulbs are [on, off, on].
    - After the third round, the three bulbs are [on, off, off].
    - So you should return 1 because there is only one bulb is on.

**Example 2:**

- **Input:** n = 0
- **Output:** 0

**Example 3:**

- **Input:** n = 1
- **Output:** 1

**Example 4:**

- **Input:** n = 3
- **Output:** 1

**Example 5:**

- **Input:** n = 4
- **Output:** 2

**Example 6:**

- **Input:** n = 9
- **Output:** 3

**Example 7:**

- **Input:** n = 10
- **Output:** 3

**Example 8:**

- **Input:** n = 100
- **Output:** 10

**Example 9:**

- **Input:** n = 1000000000
- **Output:** 31622

**Constraints:**

- `0 <= n <= 10⁹`


**Similar Questions:**

1. [672. Bulb Switcher II](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000672-bulb-switcher-ii)
2. [995. Minimum Number of K Consecutive Bit Flips](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000995-minimum-number-of-k-consecutive-bit-flips)
3. [1375. Number of Times Binary String Is Prefix-Aligned](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001375-number-of-times-binary-string-is-prefix-aligned)
4. [2485. Find the Pivot Integer](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002485-find-the-pivot-integer)


**Solution:**

We solve the Bulb Switcher problem by observing that each bulb is toggled once for every divisor of its index. A bulb remains on only if it is toggled an odd number of times, which happens exactly when its index is a perfect square. Therefore, the answer is the number of perfect squares less than or equal to `n`, which is `floor(sqrt(n))`.

## Approach

- Avoid simulating all `n` rounds, since `n` can be up to `10⁹`.
- For bulb at position `i`, it is toggled during rounds that are divisors of `i`.
- Most numbers have an even number of divisors because divisors pair up.
- A number has an odd number of divisors only when it is a perfect square.
- Bulbs at perfect-square positions remain on.
- Count perfect squares `<= n` using `floor(sqrt(n))`.
- Return the result as an integer.

Let's implement this solution in PHP: **[319. Bulb Switcher](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000319-bulb-switcher/solution.php)**

```php
<?php
/**
 * @param Integer $n
 * @return Integer
 */
function bulbSwitch(int $n): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo bulbSwitch(3) . "\n";          // Output: 1
echo bulbSwitch(0) . "\n";          // Output: 0
echo bulbSwitch(1) . "\n";          // Output: 1
echo bulbSwitch(2) . "\n";          // Output: 1
echo bulbSwitch(4) . "\n";          // Output: 2
echo bulbSwitch(9) . "\n";          // Output: 3
echo bulbSwitch(10) . "\n";         // Output: 3
echo bulbSwitch(100) . "\n";        // Output: 10
echo bulbSwitch(1000000000) . "\n"; // Output: 31622
?>
```

## Explanation

- Bulb `1`: divisors `{1}` → toggled once → on.
- Bulb `2`: divisors `{1, 2}` → toggled twice → off.
- Bulb `3`: divisors `{1, 3}` → toggled twice → off.
- Bulb `4`: divisors `{1, 2, 4}` → toggled three times → on.
- For `n = 3`, perfect squares `<= 3` are `1`, so answer is `1`.
- For `n = 9`, perfect squares are `1, 4, 9`, so answer is `3`.

## Complexity Analysis

- **Time Complexity:** `O(1)` — uses only `sqrt()` and `floor()`.
- **Space Complexity:** `O(1)` — no extra data structures are used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**