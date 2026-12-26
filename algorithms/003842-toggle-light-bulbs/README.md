3842\. Toggle Light Bulbs

**Difficulty:** Easy

**Topics:** `Mid Level`, `Array`, `Hash Table`, `Sorting`, `Simulation`, `Weekly Contest 489`

You are given an array `bulbs` of integers between 1 and 100.

There are 100 light bulbs numbered from 1 to 100. All of them are switched off initially.

For each element `bulbs[i]` in the array `bulbs`:

- If the `bulbs[i]ᵗʰ` light bulb is currently off, switch it on.
- Otherwise, switch it off.

Return the list of integers denoting the light bulbs that are on in the end, sorted in **ascending** order. If no bulb is on, return an empty list.

**Example 1:**

- **Input:** bulbs = [10,30,20,10]
- **Output:** [20,30]
- **Explanation:**
  - The `bulbs[0] = 10ᵗʰ` light bulb is currently off. We switch it on.
  - The `bulbs[1] = 30ᵗʰ` light bulb is currently off. We switch it on.
  - The `bulbs[2] = 20ᵗʰ` light bulb is currently off. We switch it on.
  - The `bulbs[3] = 10ᵗʰ` light bulb is currently on. We switch it off.
  - In the end, the 20ᵗʰ and the 30ᵗʰ light bulbs are on.


**Example 2:**

- **Input:** bulbs = [100,100]
- **Output:** []
- **Explanation:**
  - The `bulbs[0] = 100ᵗʰ` light bulb is currently off. We switch it on.
  - The `bulbs[1] = 100ᵗʰ` light bulb is currently on. We switch it off.
  - In the end, no light bulb is on.

**Example 3:**

- **Input:** bulbs = [1]
- **Output:** [1]

**Example 4:**

- **Input:** bulbs = [1,2,1]
- **Output:** [2]

**Example 5:**

- **Input:** bulbs = [5,5,5]
- **Output:** [5]

**Example 6:**

- **Input:** bulbs = [3,2,1]
- **Output:** [1,2,3]

**Example 7:**

- **Input:** bulbs = [1,2,3,1,2,3]
- **Output:** []

**Example 8:**

- **Input:** bulbs = [100,1,100,50]
- **Output:** [1,50]


**Constraints:**

- `1 <= bulbs.length <= 100`
- `1 <= bulbs[i] <= 100`


**Hint:**

1. Simulate as described


**Solution:**

We simulate the bulb toggling process using an associative array keyed by bulb number. Each occurrence of a bulb toggles its state: if present, we remove it (switch off); if absent, we add it (switch on). Finally, we extract the remaining keys and sort them in ascending order.

## Approach

- Initialize an associative array `$on = []` to represent bulbs currently switched on.
- Iterate through each bulb number in `$bulbs`.
- If the bulb is already in `$on`, remove it using `unset()` because it is toggled off.
- Otherwise, add it to `$on` because it is toggled on.
- After processing all bulbs, get the remaining bulb numbers with `array_keys($on)`.
- Sort the result in ascending order using `sort()`.
- Return the sorted array.

Let's implement this solution in PHP: **[3842. Toggle Light Bulbs](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003842-toggle-light-bulbs/solution.php)**

```php
<?php
/**
 * @param Integer[] $bulbs
 * @return Integer[]
 */
function toggleLightBulbs(array $bulbs): array
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
print_r(toggleLightBulbs([10, 30, 20, 10])) .  "\n";            // Output: [20, 30]
print_r(toggleLightBulbs([100, 100])) .  "\n";                  // Output: []
print_r(toggleLightBulbs([1])) .  "\n";                         // Output: [1]
print_r(toggleLightBulbs([1, 2, 1])) .  "\n";                   // Output: [2]
print_r(toggleLightBulbs([5, 5, 5])) .  "\n";                   // Output: [5]
print_r(toggleLightBulbs([3, 2, 1])) .  "\n";                   // Output: [1, 2, 3]
print_r(toggleLightBulbs([1, 2, 3, 1, 2, 3])) .  "\n";          // Output: []
print_r(toggleLightBulbs([100, 1, 100, 50])) .  "\n";           // Output: [1, 50]
?>
```

## Explanation

- `isset($on[$bulb])` checks whether the bulb is currently on.
- `unset($on[$bulb])` switches the bulb off.
- `$on[$bulb] = true` switches the bulb on.
- `array_keys($on)` returns only the bulbs that remain on.
- `sort($result)` ensures the final output is in ascending order.
- Duplicate bulb numbers are handled automatically by repeated toggling.

## Complexity Analysis

- **Time Complexity:** `O(n + k log k)`
  - `n` is the length of `bulbs`.
  - `k` is the number of bulbs that remain on, with `k <= 100`.
  - Sorting the remaining bulbs costs `O(k log k)`.
- **Space Complexity:** `O(k)`
  - The associative array stores at most one entry per bulb number, and there are only 100 possible bulbs.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**