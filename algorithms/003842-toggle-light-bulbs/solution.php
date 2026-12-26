<?php

class Solution {

    /**
     * @param Integer[] $bulbs
     * @return Integer[]
     */
    function toggleLightBulbs(array $bulbs): array
    {
        $on = [];

        foreach ($bulbs as $bulb) {
            if (isset($on[$bulb])) {
                unset($on[$bulb]); // Currently on -> switch off
            } else {
                $on[$bulb] = true; // Currently off -> switch on
            }
        }

        $result = array_keys($on);
        sort($result);

        return $result;
    }
}