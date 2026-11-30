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
        $this->n = $n;
        $this->discount = $discount;

        foreach ($products as $i => $productId) {
            $this->priceMap[$productId] = $prices[$i];
        }
    }

    /**
     * @param Integer[] $product
     * @param Integer[] $amount
     * @return Float
     */
    function getBill(array $product, array $amount): float
    {
        $this->customerCount++;

        $subtotal = 0;
        $count = count($product);

        for ($i = 0; $i < $count; $i++) {
            $productId = $product[$i];
            $subtotal += $amount[$i] * $this->priceMap[$productId];
        }

        if ($this->customerCount % $this->n === 0) {
            return $subtotal * (100 - $this->discount) / 100.0;
        }

        return (float) $subtotal;
    }
}

/**
 * Your Cashier object will be instantiated and called as such:
 * $obj = Cashier($n, $discount, $products, $prices);
 * $ret_1 = $obj->getBill($product, $amount);
 */