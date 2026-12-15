1992\. Find All Groups of Farmland

**Difficulty:** Medium

**Topics:** `Senior`, `Array`, `Depth-First Search`, `Breadth-First Search`, `Matrix`, `Biweekly Contest 60`

You are given a **0-indexed** `m x n` binary matrix `land` where a `0` represents a hectare of forested land and a `1` represents a hectare of farmland.

To keep the land organized, there are designated rectangular areas of hectares that consist **entirely** of farmland. These rectangular areas are called **groups**. No two groups are adjacent, meaning farmland in one group is **not** four-directionally adjacent to another farmland in a different group.

`land` can be represented by a coordinate system where the top left corner of `land` is `(0, 0)` and the bottom right corner of `land` is `(m-1, n-1)`. Find the coordinates of the top left and bottom right corner of each **group** of farmland. A **group** of farmland with a top left corner at `(r₁, c₁)` and a bottom right corner at `(r₂, c₂)` is represented by the 4-length array `[r₁, c₁, r₂, c₂]`.

Return _a 2D array containing the 4-length arrays described above for each **group** of farmland in `land`. If there are no groups of farmland, return an empty array. You may return the answer in **any order**_.

**Example 1:**

![screenshot-2021-07-27-at-12-23-15-copy-of-diagram-drawio-diagrams-net](https://assets.leetcode.com/uploads/2021/07/27/screenshot-2021-07-27-at-12-23-15-copy-of-diagram-drawio-diagrams-net.png)

- **Input:** land = [[1,0,0],[0,1,1],[0,1,1]]
- **Output:** [[0,0,0,0],[1,1,2,2]]
- **Explanation:**
  - The first group has a top left corner at `land[0][0]` and a bottom right corner at `land[0][0]`.
  - The second group has a top left corner at `land[1][1]` and a bottom right corner at `land[2][2]`.

**Example 2:**

![screenshot-2021-07-27-at-12-30-26-copy-of-diagram-drawio-diagrams-net](https://assets.leetcode.com/uploads/2021/07/27/screenshot-2021-07-27-at-12-30-26-copy-of-diagram-drawio-diagrams-net.png)

- **Input:** land = [[1,1],[1,1]]
- **Output:** [[0,0,1,1]]
- **Explanation:** The first group has a top left corner at `land[0][0]` and a bottom right corner at `land[1][1]`.

**Example 3:**

![screenshot-2021-07-27-at-12-32-24-copy-of-diagram-drawio-diagrams-net](https://assets.leetcode.com/uploads/2021/07/27/screenshot-2021-07-27-at-12-32-24-copy-of-diagram-drawio-diagrams-net.png)

- **Input:** land = [[0]]
- **Output:** []
- **Explanation:** There are no groups of farmland.

**Example 4:**

- **Input:** land = [[1]]
- **Output:** [[0,0,0,0]]

**Example 5:**

- **Input:** land = [[0,0],[0,0]]
- **Output:** []

**Example 6:**

- **Input:** land = [[1,0,1]]
- **Output:** [[0,0,0,0],[0,2,0,2]]

**Example 7:**

- **Input:** land = [[1],[0],[1]]
- **Output:** [[0,0,0,0],[2,0,2,0]]

**Example 8:**

- **Input:** land = [[1,1,1],[1,1,1]]
- **Output:** [[0,0,1,2]]

**Example 9:**

- **Input:** land = [[1,1,0,1],[1,1,0,1],[0,0,0,1]]
- **Output:** [[0,0,1,1],[0,3,2,3]]

**Constraints:**

- `m == land.length`
- `n == land[i].length`
- `1 <= m, n <= 300`
- `land` consists of only `0`'s and `1`'s.
- Groups of farmland are **rectangular** in shape.


**Hint:**

1. Since every group of farmland is rectangular, the top left corner of each group will have the smallest x-coordinate and y-coordinate of any farmland in the group.
2. Similarly, the bottom right corner of each group will have the largest x-coordinate and y-coordinate of any farmland in the group.
3. Use DFS to traverse through different groups of farmlands and keep track of the smallest and largest x-coordinate and y-coordinates you have seen in each group.


**Similar Questions:**

1. [200. Number of Islands](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/000200-number-of-islands)
2. [1905. Count Sub Islands](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001905-count-sub-islands)


**Solution:**

We use a direct matrix scan instead of DFS/BFS. Whenever we find an unprocessed `1`, it must be the top-left corner of a farmland group. Because every group is guaranteed to be rectangular and non-adjacent, we can find its bottom row and rightmost column by scanning downward and rightward, then mark the entire rectangle as processed by setting it to `0`.

## Approach

- Iterate through every cell `(r, c)` in the `m x n` matrix.
- Skip cells that are `0` or already processed farmland.
- When `land[r][c] === 1`, treat `(r, c)` as the top-left corner of a new group.
- Find the bottom row `r2` by moving downward while cells remain `1`.
- Find the rightmost column `c2` by moving rightward from `(r, c)` while cells remain `1`.
- Store `[r, c, r2, c2]` in the result.
- Mark all cells in the rectangle `[r..r2][c..c2]` as `0` so they are not processed again.
- Continue scanning until all cells are checked.

Let's implement this solution in PHP: **[1992. Find All Groups of Farmland](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001992-find-all-groups-of-farmland/solution.php)**

```php
<?php
/**
 * @param Integer[][] $land
 * @return Integer[][]
 */
function findFarmland(array $land): array
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo json_encode(findFarmland([[1,0,0],[0,1,1],[0,1,1]])) . "\n";           // Output: [[0,0,0,0],[1,1,2,2]]
echo json_encode(findFarmland([[1,1],[1,1]])) . "\n";                       // Output: [[0,0,1,1]]
echo json_encode(findFarmland([[0]])) . "\n";                               // Output: []
echo json_encode(findFarmland([[1]])) . "\n";                               // Output: [[0,0,0,0]]
echo json_encode(findFarmland([[0,0],[0,0]])) . "\n";                       // Output: []
echo json_encode(findFarmland([[1,0,1]])) . "\n";                           // Output: [[0,0,0,0],[0,2,0,2]]
echo json_encode(findFarmland([[1],[0],[1]])) . "\n";                       // Output: [[0,0,0,0],[2,0,2,0]]
echo json_encode(findFarmland([[1,1,1],[1,1,1]])) . "\n";                   // Output: [[0,0,1,2]]
echo json_encode(findFarmland([[1,1,0,1],[1,1,0,1],[0,0,0,1]])) . "\n";     // Output: [[0,0,1,1],[0,3,2,3]]
?>
```

## Explanation

- The first unvisited `1` encountered in row-major order must be the top-left corner of its group.
- Since groups are rectangular, the group extends continuously downward from the top-left cell and continuously rightward from the top-left cell.
- The bottom row is the last row where `land[row][c] === 1`.
- The rightmost column is the last column where `land[r][col] === 1`.
- Marking the entire rectangle as `0` prevents duplicate groups from being added when the scan later reaches other cells in the same rectangle.
- The non-adjacency guarantee ensures no two separate groups touch four-directionally, so this simple rectangular expansion is safe.
- The answer can be returned in any order, and this scan produces groups in row-major order.

## Complexity Analysis

- **Time Complexity:** `O(m * n)`
  - Each cell is scanned once by the outer loop.
  - Each farmland cell is marked once.
  - Boundary scans are proportional to the group dimensions and do not cause repeated processing across groups.
- **Auxiliary Space:** `O(1)` excluding the output array and input mutation.
- **Output Space:** `O(g)`, where `g` is the number of farmland groups.
- **Note:** The implementation mutates the input `land` matrix by setting processed farmland cells to `0`.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**