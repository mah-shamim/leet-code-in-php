2088\. Count Fertile Pyramids in a Land

**Difficulty:** Hard

**Topics:** `Senior Staff`, `Array`, `Dynamic Programming`, `Matrix`, `Biweekly Contest 66`

A farmer has a **rectangular grid** of land with `m` rows and `n` columns that can be divided into unit cells. Each cell is either **fertile** (represented by a `1`) or **barren** (represented by a `0`). All cells outside the grid are considered barren.

A **pyramidal plot** of land can be defined as a set of cells with the following criteria:

1. The number of cells in the set has to be **greater than** `1` and all cells must be **fertile**.
2. The **apex** of a **pyramid** is the topmost cell of the pyramid. The **height** of a pyramid is the number of rows it covers. Let `(r, c)` be the apex of the pyramid, and its height be `h`. Then, the plot comprises of cells `(i, j)` where `r <= i <= r + h - 1` **and** `c - (i - r) <= j <= c + (i - r)`.

An **inverse pyramidal** plot of land can be defined as a set of cells with similar criteria:

1. The number of cells in the set has to be **greater than** `1` and all cells must be **fertile**.
2. The **apex** of an inverse pyramid is the **bottommost** cell of the inverse pyramid. The **height** of an inverse pyramid is the number of rows it covers. Let `(r, c)` be the apex of the pyramid, and its height be `h`. Then, the plot comprises of cells `(i, j)` where `r - h + 1 <= i <= r` **and** `c - (r - i) <= j <= c + (r - i)`.

Some examples of valid and invalid pyramidal (and inverse pyramidal) plots are shown below. Black cells indicate fertile cells.

![image](https://assets.leetcode.com/uploads/2021/11/08/image.png)

Given a **0-indexed** `m x n` binary matrix `grid` representing the farmland, return _the **total number** of pyramidal and inverse pyramidal plots that can be found in `grid`_.

**Example 1:**

![1](https://assets.leetcode.com/uploads/2021/12/22/1.JPG)

- **Input:** grid = [[0,1,1,0],[1,1,1,1]]
- **Output:** 2
- **Explanation:** 
    - The 2 possible pyramidal plots are shown in blue and red respectively.
    - There are no inverse pyramidal plots in this grid.
    - Hence total number of pyramidal and inverse pyramidal plots is 2 + 0 = 2.

**Example 2:**

![2](https://assets.leetcode.com/uploads/2021/12/22/2.JPG)

- **Input:** grid = [[1,1,1],[1,1,1]]
- **Output:** 2
- **Explanation:** 
    - The pyramidal plot is shown in blue, and the inverse pyramidal plot is shown in red.
    - Hence the total number of plots is 1 + 1 = 2.

**Example 3:**

![3](https://assets.leetcode.com/uploads/2021/12/22/3.JPG)

- **Input:** grid = [[1,1,1,1,0],[1,1,1,1,1],[1,1,1,1,1],[0,1,0,0,1]]
- **Output:** 13
- **Explanation:** 
    - There are 7 pyramidal plots, 3 of which are shown in the 2nd and 3rd figures.
    - There are 6 inverse pyramidal plots, 2 of which are shown in the last figure.
    - The total number of plots is 7 + 6 = 13.

**Constraints:**

- `m == grid.length`
- `n == grid[i].length`
- `1 <= m, n <= 1000`
- `1 <= m * n <= 10⁵`
- `grid[i][j]` is either `0` or `1`.


**Hint:**

1. Think about how dynamic programming can help solve the problem.
2. For any fixed cell `(r, c)`, can you calculate the maximum height of the pyramid for which it is the apex? Let us denote this value as `dp[r][c]`.
3. How will the values at `dp[r+1][c-1]` and `dp[r+1][c+1]` help in determining the value at `dp[r][c]`?
4. For the cell `(r, c)`, is there a relation between the number of pyramids for which it serves as the apex and `dp[r][c]`? How does it help in calculating the answer?


**Similar Questions:**

1. [1277. Count Square Submatrices with All Ones](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001277-count-square-submatrices-with-all-ones)
2. [1878. Get Biggest Three Rhombus Sums in a Grid](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001878-get-biggest-three-rhombus-sums-in-a-grid)


**Solution:**

We use dynamic programming to count all downward pyramids and then reuse the same routine on the row-reversed grid to count inverse pyramids. For each fertile cell, we compute the maximum pyramid height for which it can be the apex, then add all valid heights greater than `1`. The algorithm runs in `O(m * n)` time and `O(n)` extra space.

## Approach

- Define a helper `countDownward(grid)` that counts pyramids whose apex is at the top and expand downward.
- Process rows from bottom to top because the height at `(r, c)` depends on the row below.
- Maintain a DP array where `dp[j]` is the maximum pyramid height with apex at the current row and column `j`.
- If `grid[i][j] == 0`, set the current DP value to `0`.
- If `grid[i][j] == 1`, compute:
  - `current[j] = 1 + min(left, middle, right)`
  - where `left`, `middle`, and `right` are DP values from the row below at columns `j-1`, `j`, and `j+1`.
  - Out-of-bounds values are treated as `0`.
- Add `current[j] - 1` to the answer because heights `2..current[j]` are valid pyramids, while height `1` is a single cell and is excluded.
- Count inverse pyramids by reversing the order of rows and calling `countDownward` again.

Let's implement this solution in PHP: **[2088. Count Fertile Pyramids in a Land](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002088-count-fertile-pyramids-in-a-land/solution.php)**

```php
<?php
/**
 * @param Integer[][] $grid
 * @return Integer
 */
function countPyramids(array $grid): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

/**
 * Counts pyramids whose apex is at the top and which expand downward.
 *
 * dp[j] = maximum height of a pyramid with apex at current row, column j.
 * For height > 1, the three cells directly below at j-1, j, j+1 must
 * all be apexes of pyramids of height at least height - 1.
 *
 * @param Integer[][] $grid
 * @return Integer
 */
function countDownward(array $grid): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo countPyramids([[0,1,1,0],[1,1,1,1]]) .  "\n";                                  // Output: 2
echo countPyramids([[1,1,1],[1,1,1]]) .  "\n";                                      // Output: 2
echo countPyramids([[1,1,1,1,0],[1,1,1,1,1],[1,1,1,1,1],[0,1,0,0,1]]) .  "\n";      // Output: 13
?>
```

## Explanation

- A pyramid of height `h > 1` with apex `(r, c)` requires fertile cells directly below it at `(r+1, c-1)`, `(r+1, c)`, and `(r+1, c+1)`.
- Those three cells must themselves support pyramids of height at least `h - 1`; therefore the maximum height at `(r, c)` is limited by the minimum of their DP values.
- The recurrence is:
  - `dp[r][c] = 0` if `grid[r][c] == 0`
  - `dp[r][c] = 1 + min(dp[r+1][c-1], dp[r+1][c], dp[r+1][c+1])` if fertile
- If `dp[r][c] = k`, then apex `(r, c)` contributes `k - 1` valid pyramids: heights `2, 3, ..., k`.
- Reversing the grid rows converts an inverse pyramid into a normal downward pyramid, so the same DP logic counts both orientations.

## Complexity Analysis

- **Time Complexity:** `O(m * n)` — each cell is processed once for normal pyramids and once for inverse pyramids.
- **Space Complexity:** `O(n)` — only two DP rows of length `n` are stored.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**