1791\. Find Center of Star Graph

**Difficulty:** Easy

**Topics:** `Mid Level`, `Graph Theory`, `Weekly Contest 232`

There is an undirected **star** graph consisting of `n` nodes labeled from `1` to `n`. A star graph is a graph where there is one **center** node and **exactly** `n - 1` edges that connect the center node with every other node.

You are given a 2D integer array `edges` where each <code>edges[i] = [u<sub>i</sub>, v<sub>i</sub>]</code> indicates that there is an edge between the nodes <code>u<sub>i</sub></code> and <code>v<sub>i</sub></code>. Return the center of the given star graph.

**Example 1:**

![star_graph](https://assets.leetcode.com/uploads/2021/02/24/star_graph.png)

- **Input:** edges = [[1,2],[2,3],[4,2]]
- **Output:** 2
- **Explanation:** As shown in the figure above, node 2 is connected to every other node, so 2 is the center.

**Example 2:**

- **Input:** edges = [[1,2],[5,1],[1,3],[1,4]]
- **Output:** 1

**Example 3:**

- **Input:** edges = [[2,1],[2,3]]
- **Output:** 2

**Example 4:**

- **Input:** edges = [[3,1],[2,3]]
- **Output:** 3

**Example 5:**

- **Input:** edges = [[1,2],[1,3],[1,4]]
- **Output:** 1

**Example 6:**

- **Input:** edges = [[4,5],[5,1],[5,2],[5,3]]
- **Output:** 5

**Constraints:**

- <code>3 <= n <= 10<sup>5</sup></code>
- <code>edges.length == n - 1</code>
- <code>edges[i].length == 2</code>
- <code>1 <= u<sub>i</sub>, v<sub>i</sub> <= n</code>
- <code>u<sub>i</sub> != v<sub>i</sub></code>
- The given `edges` represent a valid star graph.


**Hint:**

1. The center is the only node that has more than one edge.
2. The center is also connected to all other nodes.
3. Any two edges must have a common node, which is the center.


**Similar Questions:**

1. [2497. Maximum Star Sum of a Graph](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002497-maximum-star-sum-of-a-graph)






**Solution:**

We solve the star graph center problem by using the fact that every edge in a valid star graph contains the center node. Therefore, the center must be common to the first two edges, so we only need to compare the endpoints of `edges[0]` with the endpoints of `edges[1]`. This gives an `O(1)` time and `O(1)` space solution.

### Approach:

- Read the two endpoints of the first edge: `a = edges[0][0]`, `b = edges[0][1]`.
- In a star graph, any two edges share exactly one common node: the center.
- Check whether `a` appears in the second edge `edges[1]`.
- If `a` is connected to either endpoint of `edges[1]`, then `a` is the center.
- Otherwise, `b` must be the center.

Let's implement this solution in PHP: **[1791. Find Center of Star Graph](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001791-find-center-of-star-graph/solution.php)**

```php
<?php
/**
 * @param Integer[][] $edges
 * @return Integer
 */
function findCenter(array $edges): int
{
    ...
    ...
    ...
    /**
     * go to ./solution.php
     */
}

// Test cases
echo findCenter([[1,2],[2,3],[4,2]]) . "\n";              // Output: 2
echo findCenter([[1,2],[5,1],[1,3],[1,4]]) . "\n";        // Output: 1
echo findCenter([[2,1],[2,3]]) . "\n";                    // Output: 2
echo findCenter([[3,1],[2,3]]) . "\n";                    // Output: 3
echo findCenter([[1,2],[1,3],[1,4]]) . "\n";              // Output: 1
echo findCenter([[4,5],[5,1],[5,2],[5,3]]) . "\n";        // Output: 5
?>
```

### Explanation:

- The center node is connected to every other node, so every edge contains the center.
- The first edge contains the center as either `a` or `b`.
- The second edge must also contain the center.
- If `a` is present in the second edge, then `a` is the shared node and therefore the center.
- If `a` is not present in the second edge, the shared node must be `b`, so return `b`.
- This avoids building an adjacency list or counting degrees, making the solution constant time.

### Complexity

- **Time Complexity:** `O(1)` — only the first two edges are checked.
- **Space Complexity:** `O(1)` — only a few variables are used.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**
