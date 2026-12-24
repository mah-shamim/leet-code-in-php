<?php

class Solution {

    /**
     * @param Integer $n
     * @return Integer
     */
    function bulbSwitch(int $n): int
    {
        return (int) floor(sqrt($n));
    }
}