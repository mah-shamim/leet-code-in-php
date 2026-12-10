2295\. Replace Elements in an Array

**Difficulty:** Medium

**Topics:** `Staff`, `Array`, `Hash Table`, `Simulation`, `Weekly Contest 296`

You are given a **0-indexed** array `nums` that consists of `n` **distinct** positive integers. Apply `m` operations to this array, where in the `iᵗʰ` operation you replace the number `operations[i][0]` with `operations[i][1]`.

It is guaranteed that in the `iᵗʰ` operation:

- `operations[i][0]` **exists** in `nums`.
- `operations[i][1]` does **not** exist in `nums`.

Return _the array obtained after applying all the operations_.

**Example 1:**

- **Input:** nums = [1,2,4,6], operations = [[1,3],[4,7],[6,1]]
- **Output:** [3,2,7,1]
- **Explanation:** 
  - We perform the following operations on nums:
     - Replace the number 1 with 3. nums becomes [3,2,4,6].
     - Replace the number 4 with 7. nums becomes [3,2,7,6].
     - Replace the number 6 with 1. nums becomes [3,2,7,1].
  - We return the final array [3,2,7,1].

**Example 2:**

- **Input:** nums = [1,2], operations = [[1,3],[2,1],[3,2]]
- **Output:** [2,1]
- **Explanation:** 
  - We perform the following operations to nums:
     - Replace the number 1 with 3. nums becomes [3,2].
     - Replace the number 2 with 1. nums becomes [3,1].
     - Replace the number 3 with 2. nums becomes [2,1].
  - We return the array [2,1].

**Example 3:**

- **Input:** nums = [5], operations = [[5,10]]
- **Output:** [10]

**Example 4:**

- **Input:** nums = [1], operations = [[1,2],[2,3],[3,4]]
- **Output:** [4]

**Example 5:**

- **Input:** nums = [1,2,3], operations = []
- **Output:** [1,2,3]

**Example 6:**

- **Input:** nums = [10,20,30], operations = [[20,25]]
- **Output:** [10,25,30]

**Example 7:**

- **Input:** nums = [1,2,3,4], operations = [[4,5],[3,4],[2,3],[1,2]]
- **Output:** [2,3,4,5]

**Example 8:**

- **Input:** nums = [7,8,9], operations = [[7,1],[8,7],[9,8]]
- **Output:** [1,7,8]

**Constraints:**

- `n == nums.length`
- `m == operations.length`
- `1 <= n, m <= 10⁵`
- All the values of `nums` are **distinct**.
- `operations[i].length == 2`
- `1 <= nums[i], operations[i][0], operations[i][1] <= 10⁶`
- `operations[i][0]` will exist in `nums` when applying the `iᵗʰ` operation.
- `operations[i][1]` will not exist in `nums` when applying the `iᵗʰ` operation.


**Hint:**

1. Can you think of a data structure that will allow you to store the position of each number?
2. Use that data structure to instantly replace a number with its new value.


**Similar Questions:**

1. [448. Find All Numbers Disappeared in an Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000448-find-all-numbers-disappeared-in-an-array)
2. [2554. Maximum Number of Integers to Choose From a Range I](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002554-maximum-number-of-integers-to-choose-from-a-range-i)
3. [2557. Maximum Number of Integers to Choose From a Range II](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002557-maximum-number-of-integers-to-choose-from-a-range-ii)


**Solution:**

We solve this problem by maintaining a hash map that tracks the current index of every value in `nums`. This lets us replace any value in **O(1)** time per operation, instead of scanning the array each time. After all operations, we return the modified `nums`.

## Approach

- Build a hash map (`pos`) that maps each value in `nums` to its index.
- Iterate through each operation `[old, new]`:
  - Look up the index of `old` using the hash map.
  - Overwrite `nums[index]` with `new`.
  - Remove `old` from the map and insert `new` pointing to the same index.
- Return the updated `nums` array.

Let's implement this solution in PHP: **[2295. Replace Elements in an Array](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002295-replace-elements-in-an-array/solution.php)**

```php
<?php
/**
 * @param Integer[] $nums
 * @param Integer[][] $operations
 * @return Integer[]
 */
function arrayChange(array $nums, array $operations): array
{
    $pos = [];

    // Store the index of each number in nums.
    foreach ($nums as $i => $num) {
        $pos[$num] = $i;
    }

    foreach ($operations as [$old, $new]) {
        $index = $pos[$old];

        // Replace old value with new value.
        $nums[$index] = $new;

        // Update the position map.
        unset($pos[$old]);
        $pos[$new] = $index;
    }

    return $nums;
}

// Test cases
echo (arrayChange([1,2,4,6], [[1,3],[4,7],[6,1]])) .  "\n";         // Output: [3,2,7,1]
echo (arrayChange([1,2], [[1,3],[2,1],[3,2]])) .  "\n";             // Output: [2,1]
echo (arrayChange([5], [[5,10]])) .  "\n";                          // Output: [10]
echo (arrayChange([1], [[1,2],[2,3],[3,4]])) .  "\n";               // Output: [4]
echo (arrayChange([1,2,3], [])) .  "\n";                            // Output: [1,2,3]
echo (arrayChange([10,20,30], [[20,25]])) .  "\n";                  // Output: [10,25,30]
echo (arrayChange([1,2,3,4], [[4,5],[3,4],[2,3],[1,2]])) .  "\n";   // Output: [2,3,4,5]
echo (arrayChange([7,8,9], [[7,1],[8,7],[9,8]])) .  "\n";           // Output: [1,7,8]
?>
```

## Explanation

- Since all values in `nums` are **distinct**, a value-to-index hash map is a valid and efficient representation.
- For each operation, we don't need to scan the array — we directly jump to the correct index via the map.
- The guarantee that `operations[i][0]` exists in `nums` and `operations[i][1]` does not exist ensures:
  - `$pos[$old]` is always defined (no missing key errors).
  - No duplicate keys appear in `$pos` after insertion (no overwriting conflicts).
- We `unset($pos[$old])` to keep the map clean and avoid stale lookups if a value is reused in a later operation (as in Example 2, where `1` is removed then re-added).
- The array itself is mutated in place, so no extra array copying is required.

## Complexity Analysis

- **Time Complexity:** `O(n + m)`
  - `O(n)` to build the position map from `nums`.
  - `O(1)` per operation × `m` operations = `O(m)`.
- **Space Complexity:** `O(n)`
  - The hash map stores `n` key-value pairs (one per element of `nums`).

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**