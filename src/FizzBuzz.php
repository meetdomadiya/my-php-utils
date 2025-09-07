<?php
declare(strict_types=1);

namespace YourVendor\Utils;

class FizzBuzz {
    public static function fizzbuzz(int $n): array {
        $result = [];
        for ($i = 1; $i <= $n; $i++) {
            if ($i % 15 === 0) {
                $result[] = "FizzBuzz";
            } elseif ($i % 3 === 0) {
                $result[] = "Fizz";
            } elseif ($i % 5 === 0) {
                $result[] = "Buzz";
            } else {
                $result[] = (string)$i;
            }
        }
        return $result;
    }
}
