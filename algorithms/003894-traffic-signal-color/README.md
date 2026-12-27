3894\. Traffic Signal Color

**Difficulty:** Easy

**Topics:** `Mid Level`, `Math`, `String`, `Simulation`, `Biweekly Contest 180`

You are given an integer `timer` representing the remaining time (in seconds) on a traffic signal.

The signal follows these rules:

- If `timer == 0`, the signal is `"Green"`
- If `timer == 30`, the signal is `"Orange"`
- If `30 < timer <= 90`, the signal is `"Red"`

Return the current state of the signal. If none of the above conditions are met, return `"Invalid"`.

**Example 1:**

- **Input:** timer = 60
- **Output:** "Red"
- **Explanation:** Since `timer = 60`, and `30 < timer <= 90`, the answer is `"Red"`.

**Example 2:**

- **Input:** timer = 5
- **Output:** "Invalid"
- **Explanation:** Since `timer = 5`, it does not satisfy any of the given conditions, the answer is `"Invalid"`.

**Example 3:**

- **Input:** timer = 0
- **Output:** "Green"

**Example 4:**

- **Input:** timer = 30
- **Output:** "Orange"

**Example 5:**

- **Input:** timer = 31
- **Output:** "Red"

**Example 6:**

- **Input:** timer = 90
- **Output:** "Red"

**Example 7:**

- **Input:** timer = 91
- **Output:** "Invalid"

**Example 8:**

- **Input:** timer = 29
- **Output:** "Invalid"

**Example 9:**

- **Input:** timer = 1000
- **Output:** "Invalid"

**Constraints:**

- `0 <= timer <= 1000`


**Hint:**

1. Simulate as described


**Solution:**

We solve the traffic signal state problem by directly checking the given conditions in order. Since there are only three valid states and one fallback state, the solution is a constant-time simulation with no loops or auxiliary data structures.

## Approach

- Check whether `timer` is exactly `0`; if so, return `"Green"`.
- Check whether `timer` is exactly `30`; if so, return `"Orange"`.
- Check whether `timer` is greater than `30` and less than or equal to `90`; if so, return `"Red"`.
- If none of the conditions match, return `"Invalid"`.
- Use strict integer comparison (`===`) for exact values to avoid type-related issues in PHP.

Let's implement this solution in PHP: **[3894. Traffic Signal Color](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003894-traffic-signal-color/solution.php)**

```php
<?php
/**
 * @param Integer $timer
 * @return String
 */
function trafficSignal(int $timer): string
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo trafficSignal(60) . "\n";     // Output: Red
echo trafficSignal(5) . "\n";      // Output: Invalid
echo trafficSignal(0) . "\n";      // Output: Green
echo trafficSignal(30) . "\n";     // Output: Orange
echo trafficSignal(31) . "\n";     // Output: Red
echo trafficSignal(90) . "\n";     // Output: Red
echo trafficSignal(91) . "\n";     // Output: Invalid
echo trafficSignal(29) . "\n";     // Output: Invalid
echo trafficSignal(1000) . "\n";   // Output: Invalid
?>
```

## Explanation

- `timer == 0` represents the green signal state.
- `timer == 30` represents the orange signal state.
- Any value in the range `31 <= timer <= 90` represents the red signal state.
- Values such as `1–29`, `91+`, or any other non-matching value are invalid according to the problem rules.
- The conditions are mutually exclusive, so the order of checks does not cause conflicts.

## Complexity Analysis

- **Time Complexity:** `O(1)` — only a constant number of comparisons are performed.
- **Space Complexity:** `O(1)` — no additional memory is used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**