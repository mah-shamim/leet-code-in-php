<?php

class Solution {

    /**
     * @param Integer $timer
     * @return String
     */
    function trafficSignal(int $timer): string
    {
        if ($timer === 0) {
            return "Green";
        }

        if ($timer === 30) {
            return "Orange";
        }

        if ($timer > 30 && $timer <= 90) {
            return "Red";
        }

        return "Invalid";
    }
}