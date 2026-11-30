1357\. Apply Discount Every n Orders

**Difficulty:** Medium

**Topics:** `Senior`, `Array`, `Hash Table`, `Design`, `Biweekly Contest 20`

There is a supermarket that is frequented by many customers. The products sold at the supermarket are represented as two parallel integer arrays `products` and `prices`, where the `iᵗʰ` product has an ID of `products[i]` and a price of `prices[i]`.

When a customer is paying, their bill is represented as two parallel integer arrays `product` and `amount`, where the `jᵗʰ` product they purchased has an ID of `product[j]`, and `amount[j]` is how much of the product they bought. Their subtotal is calculated as the sum of each `amount[j] * (price of the jᵗʰ product)`.

The supermarket decided to have a sale. Every `nᵗʰ` customer paying for their groceries will be given a **percentage discount**. The discount amount is given by `discount`, where they will be given `discount` percent off their subtotal. More formally, if their subtotal is `bill`, then they would actually pay `bill * ((100 - discount) / 100)`.

Implement the `Cashier` class:

- `Cashier(int n, int discount, int[] products, int[] prices)` Initializes the object with `n`, the `discount`, and the `products` and their `prices`.
- `double getBill(int[] product, int[] amount)` Returns the final total of the bill with the discount applied (if any). Answers within `10⁻⁵` of the actual value will be accepted.


**Example 1:**

- **Input:** 
```
    ["Cashier","getBill","getBill","getBill","getBill","getBill","getBill","getBill"] [[3,50,[1,2,3,4,5,6,7],[100,200,300,400,300,200,100]],[[1,2],[1,2]],[[3,7],[10,10]],[[1,2,3,4,5,6,7],[1,1,1,1,1,1,1]],[[4],[10]],[[7,3],[10,10]],[[7,5,3,1,6,4,2],[10,10,10,9,9,9,7]],[[2,3,5],[5,3,2]]]
```
- **Output:** 
```
    [null,500.0,4000.0,800.0,4000.0,4000.0,7350.0,2500.0]
```
- **Explanation:**
```
  Cashier cashier = new Cashier(3,50,[1,2,3,4,5,6,7],[100,200,300,400,300,200,100]);
  cashier.getBill([1,2],[1,2]);                        // return 500.0. 1st customer, no discount.
  // bill = 1 * 100 + 2 * 200 = 500.
  cashier.getBill([3,7],[10,10]);                      // return 4000.0. 2nd customer, no discount.
  // bill = 10 * 300 + 10 * 100 = 4000.
  cashier.getBill([1,2,3,4,5,6,7],[1,1,1,1,1,1,1]);    // return 800.0. 3rd customer, 50% discount.
  // Original bill = 1600
  // Actual bill = 1600 * ((100 - 50) / 100) = 800.
  cashier.getBill([4],[10]);                           // return 4000.0. 4th customer, no discount.
  cashier.getBill([7,3],[10,10]);                      // return 4000.0. 5th customer, no discount.
  cashier.getBill([7,5,3,1,6,4,2],[10,10,10,9,9,9,7]); // return 7350.0. 6th customer, 50% discount.
  // Original bill = 14700, but with
  // Actual bill = 14700 * ((100 - 50) / 100) = 7350.
  cashier.getBill([2,3,5],[5,3,2]);                    // return 2500.0.  7th customer, no discount.
```

**Constraints:**

- `1 <= n <= 10⁴`
- `0 <= discount <= 100`
- `1 <= products.length <= 200`
- `prices.length == products.length`
- `1 <= products[i] <= 200`
- `1 <= prices[i] <= 1000`
- The elements in `products` are **unique**.
- `1 <= product.length <= products.length`
- `amount.length == product.length`
- `product[j] exists in products.`
- `1 <= amount[j] <= 1000`
- The elements of `product` are **unique**.
- At most `1000` calls will be made to `getBill`.
- Answers within `10⁻⁵` of the actual value will be accepted.


**Hint:**

1. Keep track of the count of the customers.
2. Check if the count of the customers is divisible by `n` then apply the discount formula.


**Similar Questions:**

1. [2288. Apply Discount to Prices](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/002288-apply-discount-to-prices)


**Solution:**

We implement a `Cashier` class that pre-indexes product prices into a hash map for O(1) lookups, tracks how many customers have been billed so far, and applies a percentage discount every `n`-th customer by checking if the running customer count is divisible by `n`. This design keeps bill computation linear in the number of items on the bill while keeping the discount logic simple and constant-time.

## Approach

- **Pre-process the product catalog:** Build a hash map (`priceMap`) from `productId → price` in the constructor. This turns price lookup from a linear search into an O(1) operation per purchased item.
- **Track customer count:** Maintain a `customerCount` field that increments on every `getBill` call, since the "every n-th customer" rule is based on order of arrival.
- **Compute subtotal:** Iterate over the purchased `product`/`amount` arrays, summing `amount[i] * priceMap[product[i]]`.
- **Apply discount conditionally:** If `customerCount % n === 0`, apply `subtotal * (100 - discount) / 100.0`; otherwise return the raw subtotal as a float.

Let's implement this solution in PHP: **[1357. Apply Discount Every n Orders](https://github.com/mah-shamim/leet-code-in-php/tree/main/algorithms/001357-apply-discount-every-n-orders/solution.php)**

```php
<?php
class Cashier {
    private int $n;
    private int $discount;
    private array $priceMap = [];
    private int $customerCount = 0;

    /**
     * @param Integer $n
     * @param Integer $discount
     * @param Integer[] $products
     * @param Integer[] $prices
     */
    function __construct(int $n, int $discount, array $products, array $prices) {
        ...
        ...
        ...
        /**
         * go to ./solution.php
         */
    }

    /**
     * @param Integer[] $product
     * @param Integer[] $amount
     * @return Float
     */
    function getBill(array $product, array $amount): float
    {
        ...
        ...
        ...
        /**
         * go to ./solution.php
         */
    }
}

/**
 * Your Cashier object will be instantiated and called as such:
 * $obj = Cashier($n, $discount, $products, $prices);
 * $ret_1 = $obj->getBill($product, $amount);
 */

// Test cases
$cashier = new Cashier(
    3,
    50,
    [1, 2, 3, 4, 5, 6, 7],
    [100, 200, 300, 400, 300, 200, 100]
);

$output = [];

$output[] = $cashier->getBill([1, 2], [1, 2]);                        // 1st customer
$output[] = $cashier->getBill([3, 7], [10, 10]);                      // 2nd customer
$output[] = $cashier->getBill([1, 2, 3, 4, 5, 6, 7], [1, 1, 1, 1, 1, 1, 1]); // 3rd (discount)
$output[] = $cashier->getBill([4], [10]);                             // 4th
$output[] = $cashier->getBill([7, 3], [10, 10]);                      // 5th
$output[] = $cashier->getBill([7, 5, 3, 1, 6, 4, 2], [10, 10, 10, 9, 9, 9, 7]); // 6th (discount)
$output[] = $cashier->getBill([2, 3, 5], [5, 3, 2]);                  // 7th

print_r($output);
?>
```

## Explanation

- The constructor receives `n`, `discount`, `products`, and `prices`. We store `n` and `discount` as instance fields, and zip `products[i]` with `prices[i]` into `priceMap`. This is a one-time O(P) cost where `P = products.length`.
- `customerCount` starts at 0 and is incremented at the top of `getBill`, so the first customer has count 1. This ensures the very first discounted customer is the n-th one (e.g., with `n = 3`, customers 1, 2 pay full price; customer 3 gets the discount).
- Inside `getBill`, we loop over `product` and `amount` in parallel. For each index `i`, we fetch the unit price via `$this->priceMap[$product[$i]]` (guaranteed to exist by constraints) and multiply by `$amount[$i]`, accumulating into `$subtotal`.
- If the customer index is a multiple of `n` (`$this->customerCount % $this->n === 0`), we scale the subtotal by `(100 - discount) / 100.0`. Using `100.0` (a float) forces floating-point division, which is required since the return type is `float` and answers are checked within `1e-5`.
- Otherwise, we cast the integer subtotal to `float` and return it directly — no discount applied.
- Because the products array elements and per-bill `product` elements are unique, we never worry about duplicate line items within a single bill.

## Complexity Analysis

- Let:
  - `P = products.length` (catalog size)
  - `M = product.length` (items on a single bill)
  - `C` = number of `getBill` calls
- **Time Complexity**:
  - Constructor: **O(P)** — one pass to build the price map.
  - `getBill`: **O(M)** — one pass over the purchased items; each price lookup is O(1) via hash map.
  - Total over all calls: **O(P + Σ M)**.
- **Space Complexity**: 
  - **O(P)** for the `priceMap` hash table; O(1) additional working space per call.
- Given constraints (`P ≤ 200`, `M ≤ 200`, `C ≤ 1000`), this is comfortably fast.

**Contact Links**

If you found this series helpful, please consider giving the **[repository](https://github.com/mah-shamim/leet-code-in-php)** a star on GitHub or sharing the post on your favorite social networks 😍. Your support would mean a lot to me[!](https://chaindoorman.com/hzk8jsphf8?key=5ba736283dafd7f94a84865e3cc3d775)
<a href="https://buymeacoffee.com/mah.shamim" target="_blank"><img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="Buy Me A Coffee" style="height: 60px !important;width: 217px !important;box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;-webkit-box-shadow: 0px 3px 2px 0px rgba(190, 190, 190, 0.5) !important;" ></a>

If you want more helpful content like this, feel free to follow me:

- **[LinkedIn](https://www.linkedin.com/in/arifulhaque/)**
- **[GitHub](https://github.com/mah-shamim)**