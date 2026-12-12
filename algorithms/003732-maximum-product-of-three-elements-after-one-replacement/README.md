3732\. Maximum Product of Three Elements After One Replacement

**Difficulty:** Medium

**Topics:** `Senior`, `Array`, `Math`, `Greedy`, `Sorting`, `Weekly Contest 474`

You are given an integer array `nums`.

You **must** replace **exactly one** element in the array with **any** integer value in the range `[-10⁵, 10⁵]` (inclusive).

After performing this single replacement, determine the **maximum possible product** of **any three** elements at **distinct indices** from the modified array.

Return _an integer denoting the **maximum product** achievable_.

**Example 1:**

- **Input:** nums = [-5,7,0]
- **Output:** 3500000
- **Explanation:** Replacing 0 with `-10⁵` gives the array `[-5, 7, -10⁵]`, which has a product `(-5) * 7 * (-10⁵) = 3500000`. The maximum product is 3500000.

**Example 2:**

- **Input:** nums = [-4,-2,-1,-3]
- **Output:** 1200000
- **Explanation:** 
    - Two ways to achieve the maximum product include:
         - `[-4, -2, -3]` → replace -2 with 10⁵ → product = `(-4) * 10⁵ * (-3) = 1200000`.
         - `[-4, -1, -3]` → replace -1 with 10⁵ → product = `(-4) * 10⁵ * (-3) = 1200000`.
    - The maximum product is 1200000.

**Example 3:**

- **Input:** nums = [0,10,0]
- **Output:** 0
- **Explanation:** There is no way to replace an element with another integer and not have a 0 in the array. Hence, the product of all three elements will always be 0, and the maximum product is 0.

**Example 4:**

- **Input:** nums = [1,2,3]
- **Output:** 600000

**Example 5:**

- **Input:** nums = [100000,100000,100000]
- **Output:** 1000000000000000

**Example 6:**

- **Input:** nums = [-100000,-100000,-100000]
- **Output:** 1000000000000000

**Example 7:**

- **Input:** nums = [100000,-100000,1]
- **Output:** 1000000000000000

**Example 8:**

- **Input:** nums = [0,0,0]
- **Output:** 0

**Example 9:**

- **Input:** nums = [99999,99998,1]
- **Output:** 999970000200000

**Constraints:**

- `3 <= nums.length <= 10⁵`
- `-10⁵ <= nums[i] <= 10⁵`


**Hint:**

1. The answer is the product of the two largest values in `nums` and `10⁵`.


**Similar Questions:**

1. [628. Maximum Product of Three Numbers](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000628-maximum-product-of-three-numbers)


**Solution:**


We solve this by noting that the replacement value should always be either `+100000` or `-100000`. The optimal product is therefore `100000 ×` the product of the two original elements with the largest absolute values. The provided PHP solution correctly tracks these two values in one pass.
## Approach

- Traverse `nums` once.
- Maintain the largest and second-largest **absolute values** seen so far.
- For each number, update these two values using `abs($num)`.
- Return `100000 * $max1 * $max2`.
- The sign of the replacement is chosen automatically: if the two selected original numbers have opposite signs, use `-100000`; otherwise use `+100000`.

Let's implement this solution in PHP: **[3732. Maximum Product of Three Elements After One Replacement](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/003732-maximum-product-of-three-elements-after-one-replacement/solution.php)**

```php
<?php
/**
 * @param Integer[] $nums
 * @return Integer
 */
function maxProduct(array $nums): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo maxProduct([-5, 7, 0]) . "\n";                    // Output: 3500000
echo maxProduct([-4, -2, -1, -3]) . "\n";              // Output: 1200000
echo maxProduct([0, 10, 0]) . "\n";                    // Output: 0
echo maxProduct([1, 2, 3]) . "\n";                     // Output: 600000
echo maxProduct([100000, 100000, 100000]) . "\n";      // Output: 1000000000000000
echo maxProduct([-100000, -100000, -100000]) . "\n";   // Output: 1000000000000000
echo maxProduct([100000, -100000, 1]) . "\n";          // Output: 1000000000000000
echo maxProduct([0, 0, 0]) . "\n";                     // Output: 0
echo maxProduct([99999, 99998, 1]) . "\n";             // Output: 999970000200000
?>
```

## Explanation

- We must replace exactly one element, but we can choose the replacement value from `[-100000, 100000]`.
- For any two original elements `a` and `b`, we can pair them with a replacement `r = ±100000` so that `a * b * r` is non-negative and has magnitude `100000 * |a * b|`.
- Thus, the best pair is the pair with the maximum absolute product, which is exactly the two elements with the largest absolute values.
- If the second-largest absolute value is `0`, the answer is `0`.
- Since `n >= 3`, such a pair always exists.

## Complexity Analysis

- **Time Complexity**: `O(n)` — one pass through the array.
- **Space Complexity**: `O(1)` — only two variables are used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**