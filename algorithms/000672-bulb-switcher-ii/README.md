672\. Bulb Switcher II

**Difficulty:** Medium

**Topics:** `Principal`, `Math`, `Bit Manipulation`, `Depth-First Search`, `Breadth-First Search`

There is a room with `n` bulbs labeled from `1` to `n` that all are turned on initially, and **four buttons** on the wall. Each of the four buttons has a different functionality where:

- **Button 1:** Flips the status of all the bulbs.
- **Button 2:** Flips the status of all the bulbs with even labels (i.e., `2, 4, ...`).
- **Button 3:** Flips the status of all the bulbs with odd labels (i.e., `1, 3, ...`).
- **Button 4:** Flips the status of all the bulbs with a label `j = 3k + 1` where `k = 0, 1, 2, ...` (i.e., `1, 4, 7, 10, ...`).

You must make **exactly** `presses` button presses in total. For each press, you may pick **any** of the four buttons to press.

Given the two integers `n` and `presses`, return _the number of **different possible statuses** after performing all `presses` button presses_.

**Example 1:**

- **Input:** n = 1, presses = 1
- **Output:** 2
- **Explanation:** 
   - Status can be:
   - [off] by pressing button 1
   - [on] by pressing button 2

**Example 2:**

- **Input:** n = 2, presses = 1
- **Output:** 3
- **Explanation:** 
   - Status can be:
   - [off, off] by pressing button 1
   - [on, off] by pressing button 2
   - [off, on] by pressing button 3

**Example 3:**

- **Input:** n = 3, presses = 1
- **Output:** 4
- **Explanation:** 
   - Status can be:
   - [off, off, off] by pressing button 1
   - [on, off, on] by pressing button 2
   - [off, on, off] by pressing button 3
   - [off, on, on] by pressing button 4

**Example 4:**

- **Input:** n = 2, presses = 0
- **Output:** 1

**Example 5:**

- **Input:** n = 2, presses = 1
- **Output:** 3

**Example 6:**

- **Input:** n = 2, presses = 2
- **Output:** 4

**Example 7:**

- **Input:** n = 2, presses = 10
- **Output:** 4

**Example 8:**

- **Input:** n = 3, presses = 1
- **Output:** 4

**Example 9:**

- **Input:** n = 3, presses = 2
- **Output:** 7

**Example 10:**

- **Input:** n = 3, presses = 3
- **Output:** 8

**Example 11:**

- **Input:** n = 1000, presses = 0
- **Output:** 1

**Example 12:**

- **Input:** n = 1000, presses = 1
- **Output:** 4

**Example 13:**

- **Input:** n = 1000, presses = 2
- **Output:** 7

**Example 14:**

- **Input:** n = 1000, presses = 1000
- **Output:** 8

**Constraints:**

- `1 <= n <= 1000`
- `0 <= presses <= 1000`


**Similar Questions:**

1. [319. Bulb Switcher](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000319-bulb-switcher)
2. [1375. Number of Times Binary String Is Prefix-Aligned](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001375-number-of-times-binary-string-is-prefix-aligned)


**Solution:**

We use a closed-form case analysis instead of simulating all button-press sequences. The key observation is that pressing the same button twice cancels out, and for `n >= 3` there are at most `8` reachable bulb states because the four button effects are not fully independent. The provided PHP solution correctly handles `presses = 0`, small `n`, and the `n >= 3` cases in constant time.

## Approach

- Handle `presses == 0`: only the initial all-on state is possible, so return `1`.
- Handle `n == 1`: only one bulb exists, and after any positive number of presses both on/off states are reachable, so return `2`.
- Handle `n == 2`:
  - With exactly one press, `3` distinct states are reachable.
  - With two or more presses, all `4` states are reachable.
- Handle `n >= 3`:
  - With one press, return `4`.
  - With two presses, return `7`.
  - With three or more presses, return `8`.
- Use constant-time branching rather than BFS/DFS or bitmask simulation.

Let's implement this solution in PHP: **[672. Bulb Switcher II](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000672-bulb-switcher-ii/solution.php)**

```php
<?php
/**
 * @param Integer $n
 * @param Integer $presses
 * @return Integer
 */
function flipLights(int $n, int $presses): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo flipLights(1, 0) . "\n";       // Output: 1
echo flipLights(1, 1) . "\n";       // Output: 2
echo flipLights(1, 5) . "\n";       // Output: 2
echo flipLights(2, 0) . "\n";       // Output: 1
echo flipLights(2, 1) . "\n";       // Output: 3
echo flipLights(2, 2) . "\n";       // Output: 4
echo flipLights(2, 10) . "\n";      // Output: 4
echo flipLights(3, 1) . "\n";       // Output: 4
echo flipLights(3, 2) . "\n";       // Output: 7
echo flipLights(3, 3) . "\n";       // Output: 8
echo flipLights(1000, 0) . "\n";    // Output: 1
echo flipLights(1000, 1) . "\n";    // Output: 4
echo flipLights(1000, 2) . "\n";    // Output: 7
echo flipLights(1000, 1000) . "\n"; // Output: 8
?>
```

## Explanation

- Button effects are applied modulo `2`, so pressing the same button twice has no net effect.
- Button `1` flips all bulbs, while buttons `2` and `3` flip even and odd bulbs respectively. Thus button `1` is equivalent to applying buttons `2` and `3` together, which limits the number of independent effects.
- For `n == 1`, button `2` affects nothing, while buttons `1`, `3`, and `4` all flip the single bulb, so only `2` states exist.
- For `n == 2`, button `4` behaves the same as button `3`, so there are at most `4` states.
- For `n >= 3`, the maximum number of distinct states is `2^3 = 8`.
- Exact press counts matter:
  - `1` press gives `4` states.
  - `2` presses give `7` states because the parity of effective button counts restricts which combinations are reachable.
  - `3` or more presses allow all `8` states by padding with canceling pairs of presses.

## Complexity Analysis

- **Time Complexity:** `O(1)` — only a few conditional checks are performed.
- **Space Complexity:** `O(1)` — no additional data structures are used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**