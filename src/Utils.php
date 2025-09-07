<?php
declare(strict_types=1);

namespace YourVendor\Utils;

class Utils {
    public static function reverseString(string $s): string {
        return strrev($s);
    }
}
