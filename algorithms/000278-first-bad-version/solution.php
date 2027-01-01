<?php

/* The isBadVersion API is defined in the parent class VersionControl.
      public function isBadVersion($version){} */

class Solution extends VersionControl {
    /**
     * @param Integer $n
     * @return Integer
     */
    function firstBadVersion(int $n): int
    {
        $left = 1;
        $right = $n;

        while ($left < $right) {
            // Avoid overflow compared to ($left + $right) / 2
            $mid = $left + intdiv($right - $left, 2);

            if ($this->isBadVersion($mid)) {
                // The first bad version is at mid or to the left.
                $right = $mid;
            } else {
                // All versions up to mid are good.
                $left = $mid + 1;
            }
        }

        return $left;
    }
}